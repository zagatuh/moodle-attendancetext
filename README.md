# Texto dinâmico + frequência

Plugin complementar para o Moodle Custom Certificate 5.2 que permite inserir textos com informações dinâmicas do usuário, curso e frequência do Attendance em um único elemento.

## Requisitos

- Moodle com Custom Certificate 5.2.14 ou superior.
- `mod_customcert >= 2026042019`.
- `mod_attendance >= 2026042100`.

## Instalação

1. Acesse **Administração do site → Plugins → Instalar plugins**.
2. Envie o arquivo ZIP.
3. Acesse **Administração do site → Notificações** para concluir.

## Utilização

Adicione o elemento **Texto dinâmico + frequência** ao modelo do certificado e insira o texto desejado utilizando os placeholders disponíveis.

## Placeholders

| Placeholder | Descrição |
|---|---|
| `{user:fullname}` | Nome completo |
| `{user:firstname}` | Primeiro nome |
| `{user:lastname}` | Sobrenome |
| `{user:email}` | E-mail |
| `{user:username}` | Nome de usuário |
| `{course:fullname}` | Nome do curso |
| `{course:shortname}` | Nome curto do curso |
| `{coursefield:shortname}` | Campo personalizado do curso |
| `{course:startdate}` | Data inicial |
| `{course:enddate}` | Data final |
| `{attendance:percentage}` | Frequência das sessões registradas |
| `{attendance:percentage_all}` | Frequência considerando todas as sessões |

As datas são exibidas no formato **DD/MM/AAAA**. Campos sem valor podem utilizar textos alternativos com `|`, como `{course:enddate|Não informado}`.

## Frequência

O percentual é calculado com base nos pontos obtidos e possíveis nas sessões do Attendance. Caso não existam sessões computáveis, o resultado padrão será `Não apurado`.

## Formatação

O elemento aceita HTML, permitindo utilizar negrito, itálico e outras formatações.

Exemplo:

```html
<b>{user:fullname}</b>
<i>{course:fullname}</i>
```

## Observações

Os placeholders são substituídos durante a geração do PDF. O plugin é experimental e deve ser testado antes de sua utilização em certificados oficiais.

## Licença

GNU General Public License (GPL).
