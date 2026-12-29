<?php

namespace dynamikasolucoesweb\suporte\models;

use yii\base\Model;

class Chamado extends Model
{
    public $titulo;
    public $email_contato;
    public $id_chamado_categoria;
    public $prioridade;
    public $descricao;
    public $files;

    public function rules()
    {
        return [
            [['titulo', 'email_contato', 'id_chamado_categoria', 'prioridade', 'descricao'], 'required', 'message' => 'O campo {attribute} é obrigatório.'],
            ['email_contato', 'email', 'message' => 'Informe um e-mail válido.'],
            [['id_chamado_categoria', 'prioridade'], 'integer'],
            [['titulo'], 'string', 'max' => 150],
            ['descricao', 'string'],
            [['files'], 'file', 
                'skipOnEmpty' => true, 
                'extensions' => 'jpg, jpeg, png, gif, bmp, webm, webp, svg, doc, docx, pdf, txt, ppt, pptx, odt, xls, xlsx, rar, zip', 
                'maxSize' => (100 * 1024 * 1024),
                'maxFiles' => 5,
                'tooMany' => 'Você pode anexar no máximo 5 arquivos.'
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'titulo' => 'Assunto da Solicitação',
            'email_contato' => 'E-mail para Contato',
            'id_chamado_categoria' => 'Categoria',
            'prioridade' => 'Prioridade',
            'descricao' => 'Descrição da Solicitação',
            'files' => 'Anexos',
        ];
    }
}
