#!/usr/bin/env python3
"""Gera a planilha universal mensal do KSS 360."""

from pathlib import Path

from openpyxl import Workbook
from openpyxl.comments import Comment
from openpyxl.formatting.rule import FormulaRule
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from openpyxl.utils import get_column_letter
from openpyxl.worksheet.datavalidation import DataValidation
from openpyxl.worksheet.page import PageMargins

OUT = Path(__file__).resolve().parent / "KSS360_Relatorio_Mensal_UNIVERSAL.xlsx"

NAVY = "0F172A"
SLATE = "334155"
BLUE = "1D4ED8"
AMBER = "FFF7ED"
AMBER_TXT = "9A3412"
LINE = "E2E8F0"
WHITE = "FFFFFF"

thin = Border(
    left=Side(style="thin", color=LINE),
    right=Side(style="thin", color=LINE),
    top=Side(style="thin", color=LINE),
    bottom=Side(style="thin", color=LINE),
)
header_fill = PatternFill("solid", fgColor=NAVY)
header_font = Font(name="Calibri", bold=True, color=WHITE, size=10)
title_font = Font(name="Calibri", bold=True, color=NAVY, size=18)
section_font = Font(name="Calibri", bold=True, color=BLUE, size=13)
body_font = Font(name="Calibri", color=SLATE, size=11)
hint_font = Font(name="Calibri", italic=True, color="64748B", size=10)
example_fill = PatternFill("solid", fgColor=AMBER)
empty_fill = PatternFill("solid", fgColor=WHITE)
wrap = Alignment(wrap_text=True, vertical="center")
center = Alignment(horizontal="center", vertical="center", wrap_text=True)


def style_header(ws, row, cols):
    ws.row_dimensions[row].height = 32
    for col in range(1, cols + 1):
        cell = ws.cell(row, col)
        cell.fill = header_fill
        cell.font = header_font
        cell.alignment = center
        cell.border = thin


def style_data_row(ws, row, cols, example=False):
    ws.row_dimensions[row].height = 22
    fill = example_fill if example else empty_fill
    font = Font(name="Calibri", color=AMBER_TXT if example else SLATE, size=11)
    for col in range(1, cols + 1):
        cell = ws.cell(row, col)
        cell.fill = fill
        cell.font = font
        cell.alignment = Alignment(vertical="center")
        cell.border = thin


def set_widths(ws, widths):
    for i, width in enumerate(widths, start=1):
        ws.column_dimensions[get_column_letter(i)].width = width


def comment(cell, text):
    cell.comment = Comment(text, "KSS 360")
    cell.comment.width = 280
    cell.comment.height = 90


def add_sheet_meta(ws):
    ws.page_setup.orientation = "landscape"
    ws.page_setup.fitToPage = True
    ws.page_setup.fitToWidth = 1
    ws.page_setup.fitToHeight = 0
    ws.page_margins = PageMargins(left=0.4, right=0.4, top=0.5, bottom=0.5)
    ws.sheet_properties.pageSetUpPr.fitToPage = True
    ws.sheet_view.showGridLines = False


def build_listas(wb):
    ws = wb.create_sheet("Listas")
    ws["A1"] = "tipo"
    ws["A2"] = "residencial"
    ws["A3"] = "comercial"
    ws["B1"] = "notificado"
    ws["B2"] = "sim"
    ws["B3"] = "nao"
    ws["C1"] = "mes"
    for i, month in enumerate(
        ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"],
        start=2,
    ):
        ws.cell(i, 3, f"2026-{month}")
    ws.sheet_state = "hidden"
    return ws


def build_readme(wb):
    ws = wb.create_sheet("LEIA-ME", 0)
    add_sheet_meta(ws)
    ws.sheet_view.showGridLines = False
    ws.merge_cells("B2:F2")
    ws["B2"] = "KSS 360 — Planilha universal mensal"
    ws["B2"].font = title_font
    ws.merge_cells("B3:F3")
    ws["B3"] = "Um arquivo por imobiliária por mês. Não altere os títulos das colunas."
    ws["B3"].font = hint_font

    blocks = [
        (5, "Como usar", [
            "1. Faça uma CÓPIA deste arquivo para cada imobiliária e para cada mês.",
            "2. Nome sugerido: KSS360_2026-09_NomeDaImobiliaria.xlsx",
            "3. Preencha só as abas BI e Garantias. Sem aceitação é opcional.",
            "4. Apague a linha laranja de exemplo antes de devolver.",
            "5. Envie o arquivo preenchido para a KSS até o dia combinado.",
        ]),
        (12, "Regras de preenchimento", [
            "Mês no BI: AAAA-MM (ex.: 2026-09). Use o seletor da coluna.",
            "Data nas Garantias: último dia do mês (ex.: 30/09/2026).",
            "Quantidades: número inteiro, sem ponto de milhar (1200).",
            "Valores em R$ ou $: use vírgula decimal (18500,00).",
            "Percentual de repasse: 12,5 — sem o sinal de %.",
            "Nome da imobiliária igual ao cadastro do portal.",
            "Nome do consultor sempre igual (Ana Souza ≠ ANA SOUZA).",
            "Sem aceitação: comercial + residencial deve fechar o total.",
            "Não crie colunas novas e não renomeie as existentes.",
        ]),
        (23, "O que cada aba alimenta no site", [
            "BI → Admin → Indicadores → Adicionar mês (carteira, Assist 360, incêndio, restrições, garantias onerosas).",
            "Garantias → Admin → Lançamentos de garantias (funil por consultor: quantidade + valor da parcela).",
            "Sem aceitação → lista de contratos sem aceitação (só se houver mudança no mês).",
        ]),
        (28, "O que a KSS sobe no portal", [
            "Indicadores: uma linha da aba BI = um mês de uma imobiliária.",
            "Garantias: uma linha da aba Garantias = um lançamento de consultor.",
            "Conversão (apólices ÷ pré-aprovados) o site calcula sozinho.",
            "Valor de M.O. do Assist 360 pode ficar em branco: o site usa (agendado + concluído) × R$ 200.",
        ]),
    ]
    for start, title, lines in blocks:
        ws.merge_cells(start_row=start, start_column=2, end_row=start, end_column=6)
        ws.cell(start, 2, title).font = section_font
        for i, line in enumerate(lines, start=start + 1):
            ws.merge_cells(start_row=i, start_column=2, end_row=i, end_column=6)
            cell = ws.cell(i, 2, line)
            cell.font = body_font
            cell.alignment = wrap
            ws.row_dimensions[i].height = 18

    ws.merge_cells("B34:F34")
    ws["B34"] = "Linha laranja = exemplo. Apague antes de enviar."
    ws["B34"].font = Font(name="Calibri", bold=True, color=AMBER_TXT, size=11)
    ws["B34"].fill = example_fill

    set_widths(ws, [3, 92, 18, 18, 18, 18])
    ws.row_dimensions[2].height = 28
    ws.print_title_rows = "1:3"
    ws.freeze_panes = "B5"


def build_bi(wb):
    ws = wb.create_sheet("BI")
    add_sheet_meta(ws)
    headers = [
        ("Imobiliária*", "Nome igual ao cadastro do portal."),
        ("Mês*", "Formato AAAA-MM. Ex.: 2026-09"),
        ("Imóveis ativos*", "Quantidade sob administração."),
        ("Assist — Agendado", "Solicitações em aberto / agendadas no mês."),
        ("Assist — Concluído", "Solicitações concluídas no mês."),
        ("Assist — Canceladas", "Solicitações canceladas no mês."),
        ("Valor M.O. custeado (R$)", "Deixe vazio para o site calcular (agendado+concluído)×200."),
        ("Seguro particular", "Imóveis com apólice particular."),
        ("Seguro KSS", "Imóveis com seguro KSS."),
        ("Seguro convencional KSS", "Seguros convencionais KSS."),
        ("Seguro provisório KSS", "Cobertura temporária / provisória."),
        ("Valor atual da fatura (R$)", "Valor pago à seguradora no mês."),
        ("% combinada de repasse", "Percentual combinado. Ex.: 12,5"),
        ("Sem aceitação — total", "Tem que ser comercial + residencial."),
        ("Sem aceitação — comercial", "Contratos comerciais sem aceitação."),
        ("Sem aceitação — residencial", "Contratos residenciais sem aceitação."),
        ("Formalizados para a imobiliária", "Já formalizados."),
        ("Com notificação KSS", "Já comunicados pela KSS."),
        ("Contratos KSI sem amparo", "Sem nenhum amparo de seguro."),
        ("Contratos KSI cobertura definitiva", "Com cobertura definitiva."),
        ("Garantia Porto", "Qtd de imóveis na fatura Porto."),
        ("Garantia Pottencial", "Qtd de imóveis na fatura Pottencial."),
        ("Garantia TOO", "Qtd de imóveis na fatura TOO."),
        ("Garantia Credaluga", "Qtd de imóveis na fatura Credaluga."),
        ("Garantia Capitalização", "Qtd de imóveis com título CAP / capitalização."),
    ]
    for col, (title, tip) in enumerate(headers, start=1):
        cell = ws.cell(1, col, title)
        comment(cell, tip)
    style_header(ws, 1, len(headers))

    example = [
        "Lago Imóveis", "2026-09", 1200, 14, 28, 3, None,
        80, 900, 40, 20, 18500.00, 12.5,
        50, 40, 10, 50, 35, 8, 1100,
        120, 80, 40, 25, 15,
    ]
    for col, value in enumerate(example, start=1):
        ws.cell(2, col, value)
    style_data_row(ws, 2, len(headers), example=True)

    for row in range(3, 22):
        style_data_row(ws, row, len(headers), example=False)

    money_cols = (7, 12)
    pct_cols = (13,)
    int_cols = (3, 4, 5, 6, 8, 9, 10, 11, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25)
    for row in range(2, 22):
        for col in money_cols:
            ws.cell(row, col).number_format = '#,##0.00'
        for col in pct_cols:
            ws.cell(row, col).number_format = '0.0'
        for col in int_cols:
            ws.cell(row, col).number_format = '0'

    mes = DataValidation(type="list", formula1="Listas!$C$2:$C$13", allow_blank=True)
    mes.error = "Use AAAA-MM, por exemplo 2026-09."
    mes.errorTitle = "Mês inválido"
    mes.prompt = "Selecione o mês de referência."
    mes.promptTitle = "Mês"
    mes.add("B2:B200")
    ws.add_data_validation(mes)

    ws.freeze_panes = "C2"
    set_widths(ws, [22, 12, 14, 16, 16, 16, 22, 16, 14, 22, 20, 22, 20, 20, 24, 24, 24, 20, 22, 28, 14, 18, 14, 18, 20])

    ws.conditional_formatting.add(
        "A2:Y2",
        FormulaRule(formula=['$A2="Lago Imóveis"'], fill=example_fill),
    )


def build_garantias(wb):
    ws = wb.create_sheet("Garantias")
    add_sheet_meta(ws)
    headers = [
        ("Imobiliária*", "Nome igual ao cadastro do portal."),
        ("Consultor*", "Sempre o mesmo nome. Uma linha por consultor no mês."),
        ("Data*", "Último dia do mês. Ex.: 30/09/2026"),
        ("Qtd cotações", "Cotações gerais do consultor no período."),
        ("Qtd cotações individuais", "Cotações individuais. Tem que ser igual às cotações gerais."),
        ("Qtd pré-aprovados", "Quantidade de pré-aprovados."),
        ("Qtd recusados", "Quantidade de recusas."),
        ("Qtd apólices emitidas", "Apólices emitidas no período."),
        ("Qtd títulos CAP", "Títulos de capitalização."),
        ("Valor da parcela — cotações ($)", "Soma do valor da parcela das cotações gerais. Sempre a parcela, não o valor cheio do contrato."),
        ("Valor da parcela — cotações individuais ($)", "Soma do valor da parcela das cotações individuais. Tem que bater com o valor das gerais."),
        ("Valor da parcela — pré-aprovados ($)", "Soma do valor da parcela dos pré-aprovados."),
        ("Valor da parcela — recusados ($)", "Soma do valor da parcela das recusas."),
        ("Valor da parcela — apólices ($)", "Soma do valor da parcela das apólices emitidas."),
        ("Valor da parcela — títulos CAP ($)", "Soma do valor da parcela dos títulos CAP."),
    ]
    for col, (title, tip) in enumerate(headers, start=1):
        cell = ws.cell(1, col, title)
        comment(cell, tip)
    style_header(ws, 1, len(headers))

    examples = [
        ["Lago Imóveis", "Ana Souza", "2026-09-30", 40, 40, 22, 18, 12, 4, 180000, 180000, 99000, 81000, 54000, 18000],
        ["Lago Imóveis", "Carlos Lima", "2026-09-30", 25, 25, 14, 11, 8, 2, 110000, 110000, 61600, 48400, 35200, 8800],
    ]
    for r, row in enumerate(examples, start=2):
        for col, value in enumerate(row, start=1):
            ws.cell(r, col, value)
        style_data_row(ws, r, len(headers), example=True)
        ws.cell(r, 3).number_format = "YYYY-MM-DD"

    for row in range(4, 42):
        style_data_row(ws, row, len(headers), example=False)
        ws.cell(row, 3).number_format = "YYYY-MM-DD"

    for row in range(2, 42):
        for col in range(4, 10):
            ws.cell(row, col).number_format = "0"
        for col in range(10, 16):
            ws.cell(row, col).number_format = '#,##0.00'

    ws.freeze_panes = "C2"
    set_widths(ws, [22, 22, 14, 14, 24, 18, 14, 20, 16, 18, 26, 22, 18, 18, 20])


def build_sem_aceitacao(wb):
    ws = wb.create_sheet("Sem aceitação")
    add_sheet_meta(ws)
    headers = [
        ("Imobiliária*", "Nome igual ao cadastro do portal."),
        ("Contrato KSI*", "Número do contrato. Não repetir o mesmo KSI."),
        ("Inquilino*", "Nome do locatário ou razão social."),
        ("Endereço", "Endereço do imóvel."),
        ("Tipo*", "residencial ou comercial."),
        ("Notificado*", "sim ou nao — se já houve comunicação KSS."),
        ("Observações", "Livre. Ex.: data do comunicado."),
    ]
    for col, (title, tip) in enumerate(headers, start=1):
        cell = ws.cell(1, col, title)
        comment(cell, tip)
    style_header(ws, 1, len(headers))

    examples = [
        ["Lago Imóveis", "KSI-5501", "Roberto Dias", "Rua das Flores 100", "residencial", "sim", "Comunicado em 10/09"],
        ["Lago Imóveis", "KSI-5502", "Padaria Central Ltda", "Av. Central 500", "comercial", "nao", "Aguardando formalização"],
    ]
    for r, row in enumerate(examples, start=2):
        for col, value in enumerate(row, start=1):
            ws.cell(r, col, value)
        style_data_row(ws, r, len(headers), example=True)

    for row in range(4, 62):
        style_data_row(ws, row, len(headers), example=False)

    tipo = DataValidation(type="list", formula1="Listas!$A$2:$A$3", allow_blank=True)
    tipo.prompt = "residencial ou comercial"
    tipo.add("E2:E200")
    ws.add_data_validation(tipo)

    notif = DataValidation(type="list", formula1="Listas!$B$2:$B$3", allow_blank=True)
    notif.prompt = "sim ou nao"
    notif.add("F2:F200")
    ws.add_data_validation(notif)

    ws.freeze_panes = "A2"
    set_widths(ws, [22, 16, 28, 36, 14, 14, 36])


def main():
    wb = Workbook()
    default = wb.active
    wb.remove(default)
    build_listas(wb)
    build_readme(wb)
    build_bi(wb)
    build_garantias(wb)
    build_sem_aceitacao(wb)
    wb.properties.title = "KSS 360 — Relatório mensal universal"
    wb.properties.creator = "KSS 360"
    wb.properties.subject = "Modelo único para as imobiliárias preencherem o BI e as Garantias todo mês"
    OUT.parent.mkdir(parents=True, exist_ok=True)
    wb.save(OUT)
    print(OUT)


if __name__ == "__main__":
    main()
