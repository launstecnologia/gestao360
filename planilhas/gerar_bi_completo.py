#!/usr/bin/env python3
"""Planilha de BI já preenchida para a imobiliária Demo."""

from pathlib import Path

from openpyxl import Workbook
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from openpyxl.utils import get_column_letter
from openpyxl.worksheet.page import PageMargins

OUT = Path(__file__).resolve().parent / "KSS360_BI_COMPLETO_DEMO.xlsx"
DESKTOP = Path.home() / "Desktop" / "KSS360_BI_COMPLETO_DEMO.xlsx"

NAVY = "0A0E16"
GREEN = "7C9E30"
WHITE = "FFFFFF"
LINE = "E4E6EA"
INK = "2C3442"

thin = Border(
    left=Side(style="thin", color=LINE),
    right=Side(style="thin", color=LINE),
    top=Side(style="thin", color=LINE),
    bottom=Side(style="thin", color=LINE),
)
header_fill = PatternFill("solid", fgColor=NAVY)
header_font = Font(name="Calibri", bold=True, color=WHITE, size=10)
body_font = Font(name="Calibri", color=INK, size=11)


def header(ws, titles):
    ws.row_dimensions[1].height = 32
    for col, title in enumerate(titles, start=1):
        cell = ws.cell(1, col, title)
        cell.fill = header_fill
        cell.font = header_font
        cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
        cell.border = thin
    ws.freeze_panes = "A2"
    ws.auto_filter.ref = f"A1:{get_column_letter(len(titles))}1"
    ws.page_setup.orientation = "landscape"
    ws.page_setup.fitToPage = True
    ws.page_setup.fitToWidth = 1
    ws.page_setup.fitToHeight = 0
    ws.page_margins = PageMargins(left=0.4, right=0.4, top=0.5, bottom=0.5)
    ws.sheet_view.showGridLines = False


def widths(ws, cols):
    for i, width in enumerate(cols, start=1):
        ws.column_dimensions[get_column_letter(i)].width = width


def paint(ws, row, cols):
    for col in range(1, cols + 1):
        cell = ws.cell(row, col)
        cell.font = body_font
        cell.border = thin
        cell.alignment = Alignment(vertical="center")


def main():
    wb = Workbook()
    wb.remove(wb.active)

    bi = wb.create_sheet("BI")
    bi_headers = [
        "Imobiliária*", "Mês*", "Imóveis ativos*",
        "Assist — Agendado", "Assist — Concluído", "Assist — Canceladas",
        "Valor M.O. custeado (R$)",
        "Seguro particular", "Seguro KSS", "Seguro convencional KSS", "Seguro provisório KSS",
        "Valor atual da fatura (R$)", "% combinada de repasse",
        "Sem aceitação — total", "Sem aceitação — comercial", "Sem aceitação — residencial",
        "Formalizados para a imobiliária", "Com notificação KSS",
        "Contratos KSI sem amparo", "Contratos KSI cobertura definitiva",
        "Garantia Porto", "Garantia Pottencial", "Garantia TOO", "Garantia Credaluga", "Garantia Capitalização",
    ]
    header(bi, bi_headers)
    # 1000 = 50 particular + 750 KSS + 50 convencional + 100 provisório + 50 sem aceitação
    # sem aceitação 40 comercial + 10 residencial
    # garantias onerosas 300+200+100+80+50 = 730
    bi_row = [
        "Demo", "2026-09", 1000,
        18, 42, 4, 12000,
        50, 750, 50, 100,
        18500, 12.5,
        50, 40, 10,
        50, 40,
        0, 900,
        300, 200, 100, 80, 50,
    ]
    for col, value in enumerate(bi_row, start=1):
        bi.cell(2, col, value)
    paint(bi, 2, len(bi_headers))
    for col in (7, 12):
        bi.cell(2, col).number_format = '#,##0.00'
    bi.cell(2, 13).number_format = '0.0'
    widths(bi, [16, 12, 16, 18, 18, 18, 24, 18, 14, 24, 22, 26, 22, 22, 26, 26, 28, 20, 24, 32, 16, 20, 14, 18, 22])

    gar = wb.create_sheet("Garantias")
    gar_headers = [
        "Imobiliária*", "Consultor*", "Data*",
        "Qtd cotações", "Qtd cotações individuais", "Qtd pré-aprovados", "Qtd recusados", "Qtd apólices emitidas", "Qtd títulos CAP",
        "Valor da parcela — cotações ($)", "Valor da parcela — cotações individuais ($)", "Valor da parcela — pré-aprovados ($)", "Valor da parcela — recusados ($)", "Valor da parcela — apólices ($)", "Valor da parcela — títulos CAP ($)",
    ]
    header(gar, gar_headers)
    consultores = [
        ["Demo", "Marina Costa", "2026-09-15", 48, 48, 30, 18, 18, 6, 216000, 216000, 135000, 81000, 81000, 27000],
        ["Demo", "Paulo Nunes", "2026-09-15", 36, 36, 22, 14, 13, 4, 162000, 162000, 99000, 63000, 58500, 18000],
        ["Demo", "Ana Souza", "2026-09-15", 28, 28, 16, 12, 9, 3, 126000, 126000, 72000, 54000, 40500, 13500],
        ["Demo", "Carlos Lima", "2026-09-15", 20, 20, 12, 8, 7, 2, 90000, 90000, 54000, 36000, 31500, 9000],
    ]
    for r, row in enumerate(consultores, start=2):
        for col, value in enumerate(row, start=1):
            gar.cell(r, col, value)
        paint(gar, r, len(gar_headers))
        gar.cell(r, 3).number_format = "YYYY-MM-DD"
        for col in range(4, 10):
            gar.cell(r, col).number_format = "0"
        for col in range(10, 16):
            gar.cell(r, col).number_format = '#,##0.00'
    widths(gar, [16, 20, 14, 14, 22, 18, 14, 22, 16, 20, 26, 24, 20, 18, 22])

    sem = wb.create_sheet("Sem aceitação")
    sem_headers = [
        "Imobiliária*", "Contrato KSI*", "Inquilino*", "Endereço", "Tipo*", "Notificado*", "Observações",
    ]
    header(sem, sem_headers)
    residenciais = [
        ("Ana Ribeiro", "Rua das Acácias 120, Centro"),
        ("Bruno Alves", "Rua do Comércio 45, Centro"),
        ("Camila Duarte", "Av. Beira-Rio 800, apto 12"),
        ("Diego Ferreira", "Rua Sete de Setembro 210"),
        ("Elena Martins", "Travessa do Lago 18"),
        ("Fábio Nogueira", "Rua Independência 960, casa 2"),
        ("Gabriela Pires", "Av. Brasil 1500, apto 34"),
        ("Henrique Costa", "Rua XV de Novembro 77"),
        ("Íris Barbosa", "Rua das Palmeiras 320"),
        ("João Pedro Lima", "Alameda Santos 55, apto 8"),
    ]
    comerciais = [
        "Mercado Boa Vista Ltda", "Padaria Central Ltda", "Farmácia São Lucas", "Oficina Rota Sul",
        "Escritório Norte Contábil", "Loja Moda Viva", "Restaurante Sabor da Praça", "Clínica Bem Estar",
        "Pet Shop Amigo Fiel", "Academia Movimento", "Papelaria Estudante", "Lavanderia Express",
        "Distribuidora Alfa", "Consultório Dr. Melo", "Ótica Visão Clara", "Auto Peças Horizonte",
        "Salão Beleza Pura", "Imobiliária Anexo Comercial", "Café do Largo", "Mercadinho da Esquina",
        "Studio Foto Luz", "Escola Infantil Pequenos", "Laboratório Vida", "Loja de Materiais Constrular",
        "Assistência Técnica Cell", "Buffet Festa Fácil", "Coworking Estação", "Floricultura Jardim",
        "Transportes Rápido", "Gráfica Impresso", "Depósito São Jorge", "Barbearia Corte Nobre",
        "Doceria Doce Lar", "Bicicletaria Pedal", "Joalheria Brilho", "Livraria Página",
        "Hotel Pousada do Sol", "Agência de Viagens Rota", "Supermercado Bairro", "Oficina do Bairro",
    ]
    ruas = [
        "Av. Central", "Rua do Porto", "Av. Industrial", "Rua Marechal", "Av. das Nações",
    ]
    row_i = 2
    for i, (nome, endereco) in enumerate(residenciais, start=1):
        values = ["Demo", f"KSI-1{i:03d}", nome, endereco, "residencial", "sim", "Comunicado em setembro/2026"]
        for col, value in enumerate(values, start=1):
            sem.cell(row_i, col, value)
        paint(sem, row_i, len(sem_headers))
        row_i += 1
    for i, nome in enumerate(comerciais, start=1):
        notificado = "sim" if i <= 30 else "nao"
        obs = "Comunicado em setembro/2026" if notificado == "sim" else "Aguardando formalização"
        values = ["Demo", f"KSI-2{i:03d}", nome, f"{ruas[i % len(ruas)]} {100 + i * 12}", "comercial", notificado, obs]
        for col, value in enumerate(values, start=1):
            sem.cell(row_i, col, value)
        paint(sem, row_i, len(sem_headers))
        row_i += 1
    widths(sem, [16, 16, 32, 40, 14, 14, 36])

    wb.properties.title = "KSS 360 — BI completo Demo 2026-09"
    wb.properties.creator = "KSS 360"
    OUT.parent.mkdir(parents=True, exist_ok=True)
    wb.save(OUT)
    wb.save(DESKTOP)
    print(OUT)
    print(DESKTOP)


if __name__ == "__main__":
    main()
