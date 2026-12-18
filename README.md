Texto dinamico + frequencia para Moodle Custom Certificate 5.2

Plugin type: customcertelement
Plugin folder: attendancetext
Component: customcertelement_attendancetext

Requisitos declarados:
- mod_customcert >= 2026042019 (Custom Certificate 5.2.14)
- mod_attendance >= 2026042100

Instalacao: envie o ZIP em Administracao do site > Plugins > Instalar plugins. O Moodle deve reconhecer o tipo Certificate elements/customcertelement. Se o instalador nao reconhecer subplugins, a pasta attendancetext deve ser colocada em moodle/mod/customcert/element/ e a instalacao concluida em Administracao do site > Notificacoes.

Adicione o elemento "Texto dinamico + frequencia" no modelo e escreva um paragrafo completo.

Placeholders:
{user:firstname}
{user:lastname}
{user:fullname}
{user:email}
{user:username}
{course:fullname}
{course:shortname}
{coursefield:shortname_do_campo}
{course:startdate}
{course:enddate}
{attendance:percentage}
{attendance:percentage_all}

Os placeholders {course:startdate} e {course:enddate} usam as datas de início e término cadastradas nas configurações do curso e são formatados numericamente como DD/MM/AAAA (por exemplo, 06/04/2026). Se uma data não estiver configurada, o campo fica vazio; use {course:enddate|data final não informada} para definir um texto alternativo.

O token attendance:percentage calcula pontos/maximo de pontos das sessoes ja registradas (taken sessions), agregando todas as atividades Presenca do curso. O token attendance:percentage_all usa o maximo de pontos de todas as sessoes, inclusive as que ainda nao foram registradas. O cálculo considera os pontos e os grupos de cada atividade conforme a API do Attendance.

O placeholder {coursefield:shortname_do_campo} consulta um campo personalizado do curso usando o shortname configurado em Administração do site > Cursos > Campos personalizados do curso.

Se o curso não tiver Attendance ou não houver sessões computáveis, o valor padrão será "Não apurado". Também é possível definir alternativa, por exemplo {attendance:percentage|Não informado}.

Nota: trata-se de um complemento experimental preparado para as versões informadas. Foi feita validação sintática PHP local; a integração precisa ser testada no Moodle de destino com um curso e aluno de teste antes de usar em certificados oficiais. O preview do editor mantém os placeholders literais; a substituição ocorre na geração do PDF para um aluno.
