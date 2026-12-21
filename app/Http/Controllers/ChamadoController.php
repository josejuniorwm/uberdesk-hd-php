<?php

// Define o pacote (namespace) onde este controller mora, para o Laravel encontrá-lo automaticamente
namespace App\Http\Controllers;

// Importa os Enums do sistema para evitar strings soltas ("ABERTO", "CLIENTE") e garantir tipagem segura
use App\Enums\Perfil;
use App\Enums\Prioridade;
use App\Enums\Status;

// Importa os Models (representam as tabelas chamados, interacoes e usuarios no banco)
use App\Models\Chamado;
use App\Models\Interacao;
use App\Models\Usuario;

// Importa classes do Laravel para tipar retornos (RedirectResponse, View), ler requisições (Request), autenticação (Auth) e validação de Enum (Rule)
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Http\Controllers\UsuarioController;

class ChamadoController extends Controller
{
    /**
     * Lista os chamados com busca por título, filtros e paginação (GET /chamados).
     */
    public function index(Request $request): View
    {
        // Pega o usuário logado na sessão atual; o @var ajuda o VS Code a saber que é um Model Usuario
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        // Inicia a consulta já trazendo cliente e técnico juntos (Eager Loading) para evitar dezenas de queries extras, ordenado do mais recente para o mais antigo
        $query = Chamado::with(['cliente', 'tecnico'])->latest();

        // Regra de segurança: se quem acessou for Cliente, restringe a busca apenas aos chamados abertos por ele
        if ($usuario->perfil === Perfil::CLIENTE) {
            $query->where('cliente_id', $usuario->id);
        }

        // Se o campo 'busca' veio preenchido na URL (?busca=...), filtra títulos que contenham o texto digitado
        if ($request->filled('busca')) {
            $query->where('titulo', 'like', '%' . $request->input('busca') . '%');
        }

        // Se o filtro 'status' veio preenchido (?status=ABERTO), filtra exatamente por aquele status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Se o filtro 'prioridade' veio preenchido (?prioridade=ALTA), filtra exatamente por aquela prioridade
        if ($request->filled('prioridade')) {
            $query->where('prioridade', $request->input('prioridade'));
        }

        // Executa a query trazendo 10 itens por página; withQueryString() mantém os filtros na URL ao clicar na página 2, 3...
        $chamados = $query->paginate(10)->withQueryString();

        // Retorna a view da listagem enviando os chamados paginados e as opções dos selects de Status e Prioridade
        return view('chamados.index', [
            'chamados'    => $chamados,
            'statuses'    => Status::cases(),
            'prioridades' => Prioridade::cases(),
        ]);
    }

    /**
     * Exibe o formulário de abertura de chamado (GET /chamados/novo).
     */
    public function create(): View
    {
        // Abre a tela de criação passando todos os casos do Enum Prioridade para montar o <select>
        return view('chamados.create', [
            'prioridades' => Prioridade::cases(),
        ]);
    }

    /**
     * Valida e salva o novo chamado no banco (POST /chamados).
     */
    public function store(Request $request): RedirectResponse
    {
        // Valida os dados vindos do formulário; se algo falhar, o Laravel volta automaticamente com os erros e os dados antigos
        $dados = $request->validate([
            'titulo'     => ['required', 'string', 'max:150'],             // Obrigatório, texto, até 150 caracteres
            'descricao'  => ['required', 'string', 'max:500'],             // Obrigatório, texto, até 500 caracteres
            'prioridade' => ['required', Rule::enum(Prioridade::class)],   // Obrigatório e precisa ser um valor válido do Enum Prioridade
        ], [
            // Mensagens personalizadas em português para exibir ao usuário caso a validação falhe
            'titulo.required'     => 'Informe um título para o chamado.',
            'titulo.max'          => 'O título deve ter no máximo 150 caracteres.',
            'descricao.required'  => 'Descreva o incidente ou solicitação.',
            'descricao.max'       => 'A descrição deve ter no máximo 500 caracteres.',
            'prioridade.required' => 'Selecione a prioridade.',
        ]);

        // Insere o registro na tabela 'chamados' sempre iniciando como ABERTO e vinculado ao usuário logado
        Chamado::create([
            'titulo'     => $dados['titulo'],
            'descricao'  => $dados['descricao'],
            'prioridade' => $dados['prioridade'],
            'status'     => Status::ABERTO,
            'cliente_id' => Auth::id(),
        ]);

        // Redireciona de volta para a listagem com uma mensagem temporária (Flash Session) de sucesso
        return redirect()
            ->route('chamados.index')
            ->with('sucesso', 'Chamado aberto com sucesso!');
    }

    /**
     * Exibe os detalhes do chamado e o histórico de interações (GET /chamados/{chamado}).
     */
    public function show(Chamado $chamado): View
    {
        // Pega o usuário logado para checar permissão de acesso
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        // Impede que um Cliente acesse pela URL um chamado que pertence a outro Cliente (retorna erro 403)
        if ($usuario->perfil === Perfil::CLIENTE && $chamado->cliente_id !== $usuario->id) {
            abort(403, 'Você não tem permissão para visualizar este chamado.');
        }

        // Carrega os relacionamentos do chamado já encontrado (Route Model Binding) para exibir na tela sem queries repetidas
        $chamado->load(['cliente', 'tecnico', 'interacoes.autor']);

        // Busca todos os Técnicos e Admins em ordem alfabética pelo campo 'nome' para preencher o select de atribuição
        $tecnicos = Usuario::whereIn('perfil', [Perfil::TECNICO, Perfil::ADMIN])
            ->orderBy('nome')
            ->get();

        // Envia tanto o $chamado quanto a lista de $tecnicos para a view de detalhes
        return view('chamados.show', compact('chamado', 'tecnicos'));
    }

    /**
     * Registra uma nova resposta/interação no chamado (POST /chamados/{chamado}/interacoes).
     */
    public function responder(Request $request, Chamado $chamado): RedirectResponse
    {
        // Pega o usuário logado para validar permissão e registrar como autor da mensagem
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        // Bloqueia Cliente tentando responder em chamado de terceiros
        if ($usuario->perfil === Perfil::CLIENTE && $chamado->cliente_id !== $usuario->id) {
            abort(403, 'Você não tem permissão para interagir neste chamado.');
        }

        // Regra de negócio: chamados fechados não podem receber novas respostas até serem reabertos
        if ($chamado->status === Status::FECHADO) {
            return redirect()
                ->route('chamados.show', $chamado)
                ->with('erro', 'Este chamado já está fechado e não aceita novas respostas.');
        }

        // Garante que a mensagem não foi enviada vazia nem curta demais
        $dados = $request->validate([
            'mensagem' => ['required', 'string', 'min:3'],
        ], [
            'mensagem.required' => 'Escreva uma mensagem antes de enviar.',
            'mensagem.min'      => 'A mensagem deve ter pelo menos 3 caracteres.',
        ]);

        // Grava a nova mensagem na tabela 'interacoes' ligada a este chamado e ao usuário logado
        Interacao::create([
            'chamado_id' => $chamado->id,
            'autor_id'   => $usuario->id,
            'mensagem'   => $dados['mensagem'],
        ]);

        // Regras automáticas que só rodam quando quem respondeu é Técnico ou Admin
        if ($usuario->perfil !== Perfil::CLIENTE) {
            // Se o chamado ainda não tinha responsável, o técnico que respondeu assume automaticamente
            if (is_null($chamado->tecnico_id)) {
                $chamado->tecnico_id = $usuario->id;
            }

            // Se o checkbox "encerrar" foi marcado, fecha o chamado; caso contrário, se ainda estava Aberto, muda para Em Andamento
            if ($request->boolean('encerrar')) {
                $chamado->status = Status::FECHADO;
            } elseif ($chamado->status === Status::ABERTO) {
                $chamado->status = Status::EM_ANDAMENTO;
            }

            // Salva as alterações de tecnico_id e status no banco
            $chamado->save();
        }

        // Volta para a tela do chamado exibindo o alerta de sucesso
        return redirect()
            ->route('chamados.show', $chamado)
            ->with('sucesso', 'Resposta registrada com sucesso!');
    }

    /**
     * Reabre um chamado fechado (PATCH /chamados/{chamado}/reabrir).
     */
    public function reabrir(Chamado $chamado): RedirectResponse
    {
        // Pega o usuário logado para checar o perfil
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        // Apenas equipe técnica ou admin pode reabrir chamados (bloqueia Cliente com HTTP 403)
        if ($usuario->perfil === Perfil::CLIENTE) {
            abort(403, 'Apenas técnicos ou administradores podem reabrir um chamado.');
        }

        // Evita reabrir um chamado que já está Aberto ou Em Andamento
        if ($chamado->status !== Status::FECHADO) {
            return redirect()
                ->route('chamados.show', $chamado)
                ->with('erro', 'Este chamado não está fechado.');
        }

        // Se já tem técnico atribuído, volta para Em Andamento; se não tem, volta para Aberto
        $chamado->status = $chamado->tecnico_id ? Status::EM_ANDAMENTO : Status::ABERTO;

        // Persiste o novo status no banco de dados
        $chamado->save();

        // Volta para os detalhes avisando que o chamado foi reaberto
        return redirect()
            ->route('chamados.show', $chamado)
            ->with('sucesso', "Chamado #{$chamado->id} reaberto com sucesso!");
    }

    /**
     * Atribui ou altera o técnico responsável pelo chamado (PATCH /chamados/{chamado}/atribuir).
     */
    public function atribuir(Request $request, Chamado $chamado): RedirectResponse
    {
        // Pega o usuário logado para checar o perfil
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        // Cliente não pode escolher ou trocar o técnico do chamado
        if ($usuario->perfil === Perfil::CLIENTE) {
            abort(403, 'Apenas técnicos ou administradores podem atribuir um chamado.');
        }

        // Valida que o tecnico_id pode ser nulo (para desatribuir) ou precisa existir na tabela 'usuarios'
        $dados = $request->validate([
            'tecnico_id' => ['nullable', 'exists:usuarios,id'],
        ]);

        // Atualiza o técnico responsável no objeto do chamado
        $chamado->tecnico_id = $dados['tecnico_id'];

        // Se o chamado estava Aberto e acabou de receber um técnico, já muda automaticamente para Em Andamento
        if ($chamado->tecnico_id && $chamado->status === Status::ABERTO) {
            $chamado->status = Status::EM_ANDAMENTO;
        }

        // Salva as mudanças no banco
        $chamado->save();

        // Redireciona de volta para a tela de detalhes com confirmação
        return redirect()
            ->route('chamados.show', $chamado)
            ->with('sucesso', 'Técnico responsável atualizado com sucesso!');
    }
}