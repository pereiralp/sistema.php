<?php

namespace App\Controllers;

use App\Models\ConteudoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ConteudoController extends BaseController
{
    protected $helpers = ['url', 'form'];

    // Página inicial
    public function index(): string
    {
        $model = new ConteudoModel();

        $dados['conteudo'] = $model->find(1);

        return view('home', $dados);
    }

    // Página de contato
    public function contato(): string
    {
        $model = new ConteudoModel();

        $dados['conteudo'] = $model->find(2);

        return view('contato', $dados);
    }

    // Lista todos os conteúdos
    public function listar(): string
    {
        $model = new ConteudoModel();

        return view('conteudo/listar', [
            'conteudos' => $model->findAll(),
        ]);
    }

    // Abre formulário de edição
    public function editar($id): string
    {
        $model = new ConteudoModel();

        $conteudo = $model->find($id);

        if ($conteudo === null) {
            throw PageNotFoundException::forPageNotFound(
                'Conteúdo não encontrado.'
            );
        }

        return view('conteudo/editar', [
            'conteudo' => $conteudo,
            'erros' => [],
        ]);
    }

    // Atualiza os dados
    public function atualizar($id)
    {
        $model = new ConteudoModel();

        $conteudo = $model->find($id);

        if ($conteudo === null) {
            throw PageNotFoundException::forPageNotFound(
                'Conteúdo não encontrado.'
            );
        }

        $dadosPost = [
            'Titulo' => $this->request->getPost('Titulo'),
            'Texto' => $this->request->getPost('Texto'),
        ];

        $regras = [
            'Titulo' => 'required|max_length[255]',
            'Texto' => 'required',
        ];

        if (! $this->validate($regras)) {
            $conteudo['Titulo'] = $dadosPost['Titulo'] ?? '';
            $conteudo['Texto'] = $dadosPost['Texto'] ?? '';

            return view('conteudo/editar', [
                'conteudo' => $conteudo,
                'erros' => $this->validator->getErrors(),
            ]);
        }

        $model->update($id, $dadosPost);

        return redirect()
            ->to(site_url('conteudos'))
            ->with('mensagem', 'Conteúdo atualizado com sucesso.');
    }
}
