 ## Problemas encontrados


 # Erros de Sintaxe / Execução

$result vs $resultado: A busca salvava em $result, mas a tabela usava $resultado->fetch_assoc().

Falta do bloco $_GET['editar']: Não havia código para carregar os dados do usuário ao clicar em editar.

Aviso de variável indefinida: $usuarioEditar causava warning por não ser inicializada como null.

 ## Falha de Segurança
Exclusão via GET (Risco CSRF): O comando de deletar roda diretamente via link URL. Isso permite que um usuário seja induzido a excluir registros indesejadamente ao clicar em um link malicioso.

Solução: Adicionou-se confirmação via JavaScript no front-end (recomendado converter para requisição POST).

## Evidências dos Testes
CRUD Validado: Cadastro, listagem, carregamento de edição e exclusão de usuários testados e funcionando sem erros.