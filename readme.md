
## Avaliação Prática de Desenvolvimento Back-end com PHP e MySQL

---

## ORIENTAÇÕES GERAIS

* É proibido o uso de internet durante a execução da prova.
* Utilize apenas os recursos disponibilizados pelo avaliador.
* O sistema deverá ser desenvolvido utilizando PHP e MySQL.
* O front-end será fornecido pelo avaliador.

---

## CONTEXTUALIZAÇÃO

A Biblioteca Escolar Futuro Digital está organizando o controle dos livros usados pelos estudantes e professores.

Atualmente, as informações dos livros são anotadas manualmente, dificultando a atualização dos registros, a consulta rápida dos dados e o acompanhamento dos exemplares emprestados.

Com o objetivo de simplificar esse processo, a escola solicitou um sistema web de gerenciamento de livros. A interface do sistema já foi desenvolvida e validada pela equipe responsável pelo projeto.

Como desenvolvedor(a) da equipe, sua responsabilidade será implementar o back-end da aplicação, criando o banco de dados e desenvolvendo as funcionalidades necessárias para realizar as operações de cadastro, consulta, atualização e exclusão dos registros de livros, conforme o modelo de dados disponibilizado pelo cliente.

---

## DIAGRAMA DE ENTIDADE E RELACIONAMENTO (DER)

### LIVRO

| Campo    | Tipo         |
| -------- | ------------ |
| id | PK INT       |
| titulo   | VARCHAR(100) |
| autor    | VARCHAR(100) |
| status   | VARCHAR(20)  |

---

## CRITÉRIOS DE AVALIAÇÃO

| Critério       |      Pontuação |
| -------------- | -------------: |
| Banco de Dados |      25 pontos |
| CRUD Completo  |      60 pontos |
| Organização    |      15 pontos |
| **Total**      | **100 pontos** |

---

## ENTREGAS

1. **banco.sql**
2. **conexao.php**
3. **listar.php** *(já existe uma parte implementada)*
4. **salvar.php**
5. **excluir.php**
6. **atualizar.php**
7. **editar.php** *(já existe uma parte implementada)*

---

## OBSERVAÇÕES

* O banco de dados deverá ser criado com base no DER fornecido.
* As informações enviadas pelos formulários deverão ser recebidas por **GET**.
* O estudante deverá implementar as operações de cadastro, consulta, atualização e exclusão utilizando PHP e MySQL.
* Os arquivos fornecidos pelo avaliador poderão ser complementados, mas sua estrutura principal deverá ser mantida.
* Mesmo que alguma funcionalidade não seja concluída, mantenha a navegação entre as páginas implementadas.

---
