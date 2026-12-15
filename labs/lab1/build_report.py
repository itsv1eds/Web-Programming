from pathlib import Path

from docx import Document
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Inches, Pt


ROOT = Path(__file__).parent
OUT = ROOT.parent / 'Отчеты'
OUT.mkdir(exist_ok=True)
IMAGES = ROOT / 'Скриншоты' / 'ноутбук'


def font(run, size=14, bold=False, family='Times New Roman'):
    run.font.name = family
    run._element.rPr.rFonts.set(qn('w:eastAsia'), family)
    run.font.size = Pt(size)
    run.bold = bold


def setup(doc):
    section = doc.sections[0]
    section.top_margin = Cm(2)
    section.bottom_margin = Cm(2)
    section.left_margin = Cm(3)
    section.right_margin = Cm(1.5)
    section.page_width = Cm(21)
    section.page_height = Cm(29.7)
    style = doc.styles['Normal']
    style.font.name = 'Times New Roman'
    style._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    style.font.size = Pt(14)
    style.paragraph_format.line_spacing = 1.5
    style.paragraph_format.space_after = Pt(0)


def paragraph(doc, value='', align=WD_ALIGN_PARAGRAPH.JUSTIFY, bold=False, size=14, indent=True, before=0, after=0):
    p = doc.add_paragraph()
    p.alignment = align
    p.paragraph_format.space_before = Pt(before)
    p.paragraph_format.space_after = Pt(after)
    if indent:
        p.paragraph_format.first_line_indent = Cm(1.25)
    font(p.add_run(value), size, bold)
    return p


def heading(doc, value):
    return paragraph(doc, value, WD_ALIGN_PARAGRAPH.CENTER, True, 14, False, 10, 6)


def code(doc, value):
    p = doc.add_paragraph()
    p.paragraph_format.left_indent = Cm(0.5)
    p.paragraph_format.right_indent = Cm(0.3)
    p.paragraph_format.line_spacing = 1
    p.paragraph_format.space_before = Pt(3)
    p.paragraph_format.space_after = Pt(4)
    font(p.add_run(value), 9, family='Courier New')


def set_cell_shading(cell, color):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement('w:shd')
    shd.set(qn('w:fill'), color)
    tc_pr.append(shd)


def cell_text(cell, value, bold=False, size=11):
    cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
    p = cell.paragraphs[0]
    p.paragraph_format.line_spacing = 1
    p.paragraph_format.space_after = Pt(0)
    font(p.add_run(value), size, bold)


def evidence(doc, image, caption, width=5.55):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(3)
    p.paragraph_format.space_after = Pt(2)
    p.add_run().add_picture(str(IMAGES / image), width=Inches(width))
    paragraph(doc, caption, WD_ALIGN_PARAGRAPH.CENTER, False, 10, False, 0, 7)


def cover(doc):
    lines = [
        'МИНИСТЕРСТВО СЕЛЬСКОГО ХОЗЯЙСТВА РОССИЙСКОЙ ФЕДЕРАЦИИ',
        'ФЕДЕРАЛЬНОЕ ГОСУДАРСТВЕННОЕ БЮДЖЕТНОЕ ОБРАЗОВАТЕЛЬНОЕ УЧРЕЖДЕНИЕ ВЫСШЕГО ОБРАЗОВАНИЯ',
        '«БАШКИРСКИЙ ГОСУДАРСТВЕННЫЙ АГРАРНЫЙ УНИВЕРСИТЕТ»',
    ]
    for item in lines:
        paragraph(doc, item, WD_ALIGN_PARAGRAPH.CENTER, False, 13, False)
    paragraph(doc, '', indent=False, after=8)
    for item in [
        'Факультет: Экономический',
        'Кафедра: Цифровых технологий и прикладной информатики',
        'Направление подготовки: Бизнес-информатика',
        'Квалификация выпускника: бакалавр',
        'Курс 4, группа 401',
    ]:
        paragraph(doc, item, WD_ALIGN_PARAGRAPH.LEFT, False, 13, False)
    paragraph(doc, '', indent=False, after=10)
    paragraph(doc, 'Ополев Владислав Максимович', WD_ALIGN_PARAGRAPH.CENTER, True, 14, False)
    paragraph(doc, 'Лабораторная работа №1', WD_ALIGN_PARAGRAPH.CENTER, True, 14, False)
    paragraph(doc, 'Клиент серверная архитектура и HTTP протокол', WD_ALIGN_PARAGRAPH.CENTER, True, 14, False)
    paragraph(doc, '', indent=False, after=8)
    for item in ['«К защите допускаю»', 'Руководитель:', '____________________________', '(ученая степень, звание, ФИО)', '____________________________', '(подпись)', '«____» ______________ 2026 г.']:
        paragraph(doc, item, WD_ALIGN_PARAGRAPH.RIGHT, False, 12, False)
    paragraph(doc, '', indent=False, after=2)
    for item in ['Оценка при защите:', '____________________________', '(подпись)', '«____» ______________ 2026 г.']:
        paragraph(doc, item, WD_ALIGN_PARAGRAPH.LEFT, False, 12, False)
    paragraph(doc, 'Уфа 2026', WD_ALIGN_PARAGRAPH.CENTER, False, 12, False, 2)
    doc.add_page_break()


def build():
    doc = Document()
    setup(doc)
    cover(doc)
    heading(doc, 'Лабораторная работа №1')
    heading(doc, 'Клиент серверная архитектура и HTTP протокол')
    paragraph(doc, 'Цель работы: изучить особенности клиент серверного взаимодействия, выполнить HTTP запросы к REST API и проанализировать параметры полученных ответов.')

    heading(doc, '1 Анализ запросов document и Fetch')
    paragraph(doc, 'Для проверки использована локальная HTML страница. При её открытии браузер выполняет запрос типа document для получения HTML. После загрузки встроенный скрипт запускает Fetch запрос к JSONPlaceholder и получает данные поста без перезагрузки страницы.')
    evidence(doc, 'document_and_fetch_Safari.png', 'Рисунок 1 - Окно Safari с результатом document и Fetch запросов')
    paragraph(doc, 'Запрос document имеет метод GET, код 200 OK и тип содержимого text/html: он загружает саму страницу. Fetch запрос также выполнен методом GET и завершился с кодом 200 OK, но его ответ имеет тип application/json; charset=utf-8 и используется скриптом для получения данных. Размер и время ответа зависят от сети и фиксируются браузером в момент обращения.')

    heading(doc, '2 Запросы к REST API')
    paragraph(doc, 'Запросы выполнены к учебному тестовому сервису JSONPlaceholder. Для POST запроса передано тело в формате JSON и установлен заголовок Content-Type: application/json.')
    code(doc, 'GET https://jsonplaceholder.typicode.com/posts\nGET https://jsonplaceholder.typicode.com/posts/1\nPOST https://jsonplaceholder.typicode.com/posts\n{"title":"Моя лабораторная работа","body":"Текст поста","userId":1}\nDELETE https://jsonplaceholder.typicode.com/posts/1')
    evidence(doc, 'GET_posts_Safari.png', 'Рисунок 2 - GET запрос списка постов в Safari', 5.55)
    evidence(doc, 'POST_posts_Terminal.png', 'Рисунок 3 - POST запрос и ответ 201 Created в Terminal', 5.25)
    evidence(doc, 'DELETE_posts_1_Terminal.png', 'Рисунок 4 - DELETE запрос и ответ 200 OK в Terminal', 5.25)
    paragraph(doc, 'GET /posts и GET /posts/1 завершились кодом 200 OK: сервер успешно передал список ресурсов и конкретный ресурс. POST /posts завершился кодом 201 Created, что означает создание тестового ресурса. DELETE /posts/1 вернул 200 OK и пустой JSON объект: в тестовом API команда удаления успешно принята.')

    heading(doc, '3 Получение ответа с помощью curl')
    code(doc, 'curl -i https://jsonplaceholder.typicode.com/users/1')
    paragraph(doc, 'Команда curl была выполнена с параметром -i, поэтому в терминале одновременно показаны заголовки и JSON тело ответа.')
    evidence(doc, 'curl_i_users_1_compact_Terminal.png', 'Рисунок 5 - Ответ сервиса на запрос curl -i /users/1', 4.65)
    paragraph(doc, 'Код состояния 200 OK подтверждает успешную обработку запроса. Заголовок Content-Type: application/json; charset=utf-8 указывает формат и кодировку тела. В JSON объекте присутствуют поля id, name, username, email, address, phone, website и company; они описывают пользователя и связанные с ним контактные данные.')

    heading(doc, '4 Классификация веб приложений')
    table = doc.add_table(rows=1, cols=3)
    table.style = 'Table Grid'
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    headers = ['Сервис', 'Тип', 'Обоснование']
    for cell, value in zip(table.rows[0].cells, headers):
        set_cell_shading(cell, 'D9EAF7')
        cell_text(cell, value, True)
    data = [
        ('Gmail', 'SPA', 'Письма и папки открываются без полной перезагрузки страницы.'),
        ('Ozon', 'SSR', 'Содержимое страниц может быть сформировано сервером для быстрой первой загрузки.'),
        ('Telegram Web', 'PWA', 'Веб приложение может устанавливаться и работать как отдельное приложение.'),
    ]
    for service, kind, reason in data:
        row = table.add_row().cells
        cell_text(row[0], service)
        cell_text(row[1], kind)
        cell_text(row[2], reason)

    heading(doc, 'Вывод')
    paragraph(doc, 'Выполнены GET, POST и DELETE запросы к REST API; получен JSON ответ через curl. Различие document и Fetch подтверждено снимками Safari и Terminal с ноутбука.')
    doc.save(OUT / 'Ополев ЛР1 HTTP.docx')


if __name__ == '__main__':
    build()
