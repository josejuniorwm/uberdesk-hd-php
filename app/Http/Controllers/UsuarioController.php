<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\Perfil;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;





class UsuarioController extends Controller
{
    /**
     * Garante que apenas Admins acessem a gestão de usuários.
     */
    private function autorizarAdmin(): void
    {
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        if ($usuario->perfil !== Perfil::ADMIN) {
            abort(403, 'Acesso somente a adminstradores');
        }
    }
    /**
     * Lista todos os usuários cadastrados (GET /usuarios).
     */
    public function index(): View
    {
        $this->autorizarAdmin();
        $usuarios = Usuario::orderBy('nome')->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }
    /**
     * Exibe o formulário de cadastro de usuário (GET /usuarios/novo).
     */

    public function create(): View
    {
        $this->autorizarAdmin();
        return view('usuarios.create', [
            'perfils' => Perfil::cases(),
        ]);
    }

    
    /**
     * Salva um novo usuário no banco (POST /usuarios).
     */
    public function store(Request $request): RedirectResponse
    {
        $this->autorizarAdmin();

        $dados = $request->validate([
            'nome'   => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'senha'  => ['required', 'string', 'min:6'],
            'perfil' => ['required', Rule::enum(Perfil::class)],
        ], [
            'nome.required'   => 'Informe o nome do usuário.',
            'email.required'  => 'Informe o e-mail.',
            'email.email'     => 'Informe um e-mail válido.',
            'email.unique'    => 'Este e-mail já está cadastrado.',
            'senha.required'  => 'Informe uma senha.',
            'senha.min'       => 'A senha deve ter no mínimo 6 caracteres.',
            'perfil.required' => 'Selecione o perfil.',
        ]);

        Usuario::create([
            'nome'   => $dados['nome'],
            'email'  => $dados['email'],
            'senha'  => Hash::make($dados['senha']),
            'perfil' => $dados['perfil'],
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('sucesso', 'Usuário cadastrado com sucesso!');
    }

    /**
     * Exibe o formulário de edição (GET /usuarios/{usuario}/editar).
     */

    public function edi(Usuario $usuario): View
    {
        $this->autorizarAdmin();
        return view('usuarios.edit', [
            'usuario' => $usuario,
            'perfis' => Perfil::cases(),
        ]);
    }

    /**
     * Atualiza os dados do usuário (PUT /usuarios/{usuario}).
     */
    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $this->autorizarAdmin();

        $dados = $request->validate([
            'nome'   => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email', 'max:150', Rule::unique('usuarios', 'email')->ignore($usuario->id)],
            'senha'  => ['nullable', 'string', 'min:6'],
            'perfil' => ['required', Rule::enum(Perfil::class)],
        ]);
        
        $usuario->nome = $dados['nome'];
        $usuario->email = $dados['email'];
        $usuario->perfil = $dados['perfil'];

        // Só troca a senha se o Admin preencheu o campo
        if(!empty($dados['senha'])){
            $usuario->senha = Hash::make($dados['senha']);
        }
        $usuario->save();
        return redirect()
            ->route('usuarios.index')
            ->with('sucesso', 'Usuario atualizado com sucesso!');
    }


    //
}
