# IA Transparente — Plugin WordPress

**Declaração de uso de inteligência artificial para sites jornalísticos**

Desenvolvido para o site **Agenzia** (agenzia.inf.br), projeto pedagógico da **Faculdade Cásper Líbero** sob coordenação do professor Eduardo Nunomura

---

## Sobre o plugin

O *IA Transparente* adiciona uma caixa de declaração de uso de IA em cada post e página do WordPress. A ideia central é dar transparência ao leitor sobre como — e quanto — a Inteligência Artificial participou da produção de cada matéria.

O plugin é movido por uma convicção pedagógica: em um site produzido por estudantes de Jornalismo, declarar o uso de IA não é uma obrigação burocrática, mas um exercício ético e uma competência profissional do século XXI.

---

## Funcionalidades

- **Meta box no editor** com campos para cada etapa da produção jornalística
- **Sistema de pontuação** que classifica o nível de uso de IA automaticamente
- **Declaração pública** exibida ao final de cada post publicado
- **Ferramentas utilizadas**: lista as IAs usadas (ChatGPT, Claude, Gemini etc.)
- **Justificativa opcional**: espaço para o autor explicar o uso de IA
- **Opção "Não declarar"**: para os casos em que os autores optam por não divulgar

---

## Sistema de pontuação

| Etapa              | Humano | Auxílio de IA | Integral por IA |
|--------------------|--------|---------------|-----------------|
| Pauta              | 0      | 2             | —               |
| Apuração           | 0      | 3             | —               |
| Texto              | 0      | 4             | 11              |
| Imagens / Gráficos | 0      | —             | 5               |
| Revisão / Edição   | 0      | 1             | —               |
| Checagem de Fatos  | 0      | 1             | —               |

**Níveis:**
- 0 pontos → Autoria Humana Exclusiva
- 1–3 pontos → Uso Mínimo de IA
- 4–8 pontos → Uso Moderado de IA
- 9+ pontos → Alto Uso de IA

O peso 5 para imagens geradas por IA e 11 para texto integral refletem uma escolha editorial deliberada: geração de conteúdo substitutivo tem peso maior do que auxílio de pesquisa ou revisão.

---

## Instalação

1. Copie a pasta `ia-transparente/` para `wp-content/plugins/`
2. Ative o plugin no painel WordPress em **Plugins → Plugins instalados**
3. Edite qualquer post ou página para ver o meta box **Declaração de Uso de IA**

Ou faça upload do arquivo `.zip` via **Plugins → Adicionar novo → Fazer upload do plugin**.

---

## Estrutura de arquivos

```
ia-transparente/
├── ia-transparente.php       # Plugin principal (PHP + CSS admin inline)
├── js/
│   └── ia-transparente.js    # Preview dinâmico no editor
├── css/
│   └── ia-transparente.css   # Estilos da declaração no front-end
└── README.md
```

---

## Meta keys (banco de dados)

> **Regra crítica:** nunca renomear estas chaves. Há posts publicados com dados salvos.

| Meta key                              | Descrição              |
|---------------------------------------|------------------------|
| `_ia_transparente_geracao_titulos`    | Pauta                  |
| `_ia_transparente_geracao_imagens`    | Apuração               |
| `_ia_transparente_geracao_texto`      | Texto                  |
| `_ia_transparente_geracao_midia`      | Imagens / Gráficos     |
| `_ia_transparente_revisao`            | Revisão / Edição       |
| `_ia_transparente_checagem`           | Checagem de Fatos      |
| `_ia_transparente_ias_utilizadas`     | Array de ferramentas   |
| `_ia_transparente_ias_outras`         | Outras ferramentas     |
| `_ia_transparente_justificativa`      | Justificativa          |
| `_ia_transparente_nao_declarar`       | Flag "não declarar"    |

---

## Contribuição e alfabetização digital

Este projeto é um laboratório vivo do Projeto Agenzia, da Faculdade Cásper Líbero. Alunos e pesquisadores são encorajados a participar do seu desenvolvimento. Se você encontrou um bug, quer sugerir uma melhoria no código ou acredita que os pesos da pontuação (ex: Pauta=2, Texto=11) devem ser debatidos e alterados, utilize as ferramentas do GitHub:

- **[Issues](../../issues):** Para relatar problemas ou sugerir novos critérios editoriais.
- **[Pull Requests](../../pulls):** Para propor alterações diretas no código ou na documentação.

Participar aqui é o estágio final da sua alfabetização digital — e não se esqueça: a transparência algorítmica é um processo em constante construção coletiva.

---

## Versão

**1.2.1** — Licença: GPL v2 ou posterior

Autor: Eduardo Nunomura — [agenzia.inf.br](https://agenzia.inf.br)
