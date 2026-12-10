## Módulo 01 - Fase 1

- Passei algumas dificuldades na hora de configurar o `Dockerfile`, pois nao encontrei exatamente um conteúdo completo para instalação das extensões.

### Solução

- Ao ir instalando e rodando o `Dockerfile`, ele pedia algumas extensões. Usei o nome delas para pesquisar em fóruns como o Stack Overflow e na documentação oficial.

---

## Módulo 02 - Fase 1

- após fazer a instalação do PHPStan meu codigo inteiro deu erro em return,comentários e etc pois muitas coisas precisam ser exatamente como descrito assim como em um return de array que deveria ser por exemplo o retorno completo do `json_encode` que retorna string OU false caso não consiga, então o retorno esperava eu tratar pra sempre retornar string ou então eu especificar no comentário pro phpstan

### Solução

- tive que olhar todos os link's que o phpstan coloca junto do erro além de ter um curso no youtube que demonstra mais ou menos o padrão de resolução para os erros que são mais relacionados ao PHPStan, assim eu consegui ir refatorando coisa por coisa, do nivel 1 até o maximo.