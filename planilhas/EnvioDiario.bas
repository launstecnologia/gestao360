Attribute VB_Name = "EnvioDiario"
Option Explicit

' Cole este módulo na planilha universal salva como .xlsm.
' Aba Envio: B1 = URL, B2 = token (o mesmo de PLANILHA_IMPORT_TOKEN no servidor).
' Rode InstalarHorario8h uma vez. O Windows abre a planilha todo dia às 8h e envia.

Private horarioMarcado As Date

Public Sub Auto_Open()
    AgendarProxima8h
End Sub

Public Sub Auto_Close()
    On Error Resume Next
    If horarioMarcado > 0 Then
        Application.OnTime EarliestTime:=horarioMarcado, Procedure:="EnviarSeAgendado", Schedule:=False
    End If
End Sub

Public Sub InstalarHorario8h()
    Dim pasta As String
    Dim vbs As String
    Dim comando As String
    Dim sh As Object
    Dim codigo As Long

    On Error GoTo falha
    Call ConfigWs(True)
    Call GarantirHorario
    pasta = ThisWorkbook.Path
    If pasta = "" Then
        Avisar "Salve a planilha no computador antes de instalar o horário."
        Exit Sub
    End If

    vbs = pasta & "\KSS360_enviar.vbs"
    GravarVbs vbs, ThisWorkbook.FullName

    comando = "schtasks /Create /F /SC DAILY /ST " & Format$(HorarioEnvio(), "hh:mm") & " /TN ""KSS360 Envio planilha"" /TR " & _
        """wscript.exe //B \""" & vbs & "\"""""
    Set sh = CreateObject("WScript.Shell")
    codigo = sh.Run(comando, 0, True)
    If codigo <> 0 Then
        Avisar "Não consegui criar a tarefa do Windows (código " & codigo & "). Crie manualmente: todo dia às 08:00, ação wscript.exe //B """ & vbs & """."
        Exit Sub
    End If
    AgendarProxima8h
    Avisar "Pronto. Todo dia às " & Format$(HorarioEnvio(), "hh:mm") & " a planilha é enviada para o banco."
    Exit Sub
falha:
    Avisar "Falha ao instalar o horário: " & Err.Description
End Sub

Public Sub EnviarPlanilhaDiaria()
    Enviar False
End Sub

Public Sub EnviarSeAgendado()
    Enviar True
    AgendarProxima8h
End Sub

Private Sub AgendarProxima8h()
    On Error Resume Next
    If horarioMarcado > 0 Then
        Application.OnTime EarliestTime:=horarioMarcado, Procedure:="EnviarSeAgendado", Schedule:=False
    End If
    On Error GoTo 0
    horarioMarcado = Proxima8h()
    Application.OnTime EarliestTime:=horarioMarcado, Procedure:="EnviarSeAgendado", Schedule:=True
End Sub

Private Function Proxima8h() As Date
    Dim alvo As Date
    Dim hora As Date
    hora = HorarioEnvio()
    alvo = Date + TimeSerial(Hour(hora), Minute(hora), 0)
    If Now >= alvo Then alvo = alvo + 1
    Proxima8h = alvo
End Function

Private Function HorarioEnvio() As Date
    Dim ws As Worksheet
    Dim texto As String
    Set ws = ConfigWs(False)
    If Not ws Is Nothing Then
        texto = Trim$(CStr(ws.Range("B4").Value))
        If IsDate(texto) And texto <> "" Then
            HorarioEnvio = TimeValue(texto)
            Exit Function
        End If
    End If
    HorarioEnvio = TimeSerial(8, 0, 0)
End Function

Private Sub GarantirHorario()
    Dim ws As Worksheet
    Set ws = ConfigWs(False)
    If ws Is Nothing Then Exit Sub
    ws.Range("A4").Value = "Horario"
    If Trim$(CStr(ws.Range("B4").Value)) = "" Then ws.Range("B4").Value = "08:00"
End Sub

Private Sub Enviar(ByVal pularSeJaEnviouHoje As Boolean)
    Dim ws As Worksheet
    Dim url As String
    Dim token As String
    Dim caminho As String
    Dim resposta As String
    Dim status As Long

    On Error GoTo falha
    Set ws = ConfigWs(Not pularSeJaEnviouHoje)
    If ws Is Nothing Then
        Avisar "Crie a aba Envio com a URL em B1 e o token em B2."
        Exit Sub
    End If

    If pularSeJaEnviouHoje Then
        If IsDate(ws.Range("B3").Value) Then
            If DateValue(ws.Range("B3").Value) = Date Then Exit Sub
        End If
    End If

    url = Trim$(CStr(ws.Range("B1").Value))
    token = Trim$(CStr(ws.Range("B2").Value))
    If url = "" Or token = "" Then
        Avisar "Preencha a aba Envio: URL em B1 e token em B2."
        Exit Sub
    End If

    caminho = CopiarParaXlsx()
    status = PostarArquivo(url, token, caminho, resposta)
    On Error Resume Next
    Kill caminho
    On Error GoTo falha

    If status >= 200 And status < 300 And InStr(1, resposta, """ok"":true", vbTextCompare) > 0 Then
        ws.Range("B3").Value = Now
        ws.Range("A3").Value = "Ultimo envio"
        ThisWorkbook.Save
        Registrar "Envio ok (" & status & "): " & resposta
        If Not pularSeJaEnviouHoje Then Avisar "Planilha enviada para o banco."
    Else
        Registrar "Falha (" & status & "): " & resposta
        Avisar "O banco não aceitou a planilha (" & status & ")." & vbCrLf & resposta
    End If
    Exit Sub
falha:
    Registrar "Erro: " & Err.Description
    Avisar "Não foi possível enviar: " & Err.Description
End Sub

Private Function ConfigWs(ByVal criar As Boolean) As Worksheet
    Dim ws As Worksheet
    On Error Resume Next
    Set ws = ThisWorkbook.Worksheets("Envio")
    On Error GoTo 0
    If ws Is Nothing And criar Then
        Set ws = ThisWorkbook.Worksheets.Add(After:=ThisWorkbook.Worksheets(ThisWorkbook.Worksheets.Count))
        ws.Name = "Envio"
        ws.Range("A1").Value = "URL"
        ws.Range("B1").Value = "https://imobiliaria.ksssolucoes.com.br/api/planilha"
        ws.Range("A2").Value = "Token"
        ws.Range("B2").Value = ""
        ws.Range("A3").Value = "Ultimo envio"
        ws.Range("A4").Value = "Horario"
        ws.Range("B4").Value = "08:00"
        ws.Columns("A:B").ColumnWidth = 28
        ws.Columns("B").ColumnWidth = 72
    End If
    Set ConfigWs = ws
End Function

Private Function CopiarParaXlsx() As String
    Dim candidatos As Variant
    Dim nomes() As Variant
    Dim i As Long
    Dim n As Long
    Dim novo As Workbook
    Dim destino As String

    candidatos = Array("BI", "Garantias", "Sem aceitação")
    n = 0
    For i = LBound(candidatos) To UBound(candidatos)
        If PlanilhaExiste(CStr(candidatos(i))) Then
            ReDim Preserve nomes(0 To n)
            nomes(n) = CStr(candidatos(i))
            n = n + 1
        End If
    Next i
    If n = 0 Then Err.Raise vbObjectError + 1, "EnvioDiario", "Não encontrei as abas BI, Garantias ou Sem aceitação."

    ThisWorkbook.Worksheets(nomes).Copy
    Set novo = ActiveWorkbook
    destino = Environ$("TEMP") & "\KSS360_" & Format$(Now, "yyyymmdd_hhnnss") & ".xlsx"
    Application.DisplayAlerts = False
    novo.SaveAs Filename:=destino, FileFormat:=51
    novo.Close SaveChanges:=False
    Application.DisplayAlerts = True
    CopiarParaXlsx = destino
End Function

Private Function PlanilhaExiste(ByVal nome As String) As Boolean
    Dim ws As Worksheet
    On Error Resume Next
    Set ws = ThisWorkbook.Worksheets(nome)
    PlanilhaExiste = Not ws Is Nothing
End Function

Private Function PostarArquivo(ByVal url As String, ByVal token As String, ByVal caminho As String, ByRef resposta As String) As Long
    Dim boundary As String
    Dim corpo As Object
    Dim arquivo As Object
    Dim http As Object

    boundary = "----KSS360" & Format$(Now, "yyyymmddhhnnss")
    Set corpo = CreateObject("ADODB.Stream")
    corpo.Type = 1
    corpo.Open
    corpo.Write TextoParaBytes("--" & boundary & vbCrLf & _
        "Content-Disposition: form-data; name=""planilha""; filename=""KSS360.xlsx""" & vbCrLf & _
        "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" & vbCrLf & vbCrLf)

    Set arquivo = CreateObject("ADODB.Stream")
    arquivo.Type = 1
    arquivo.Open
    arquivo.LoadFromFile caminho
    corpo.Write arquivo.Read
    arquivo.Close

    corpo.Write TextoParaBytes(vbCrLf & "--" & boundary & "--" & vbCrLf)
    corpo.Position = 0

    Set http = CreateObject("MSXML2.ServerXMLHTTP.6.0")
    http.Open "POST", url, False
    http.setRequestHeader "Content-Type", "multipart/form-data; boundary=" & boundary
    http.setRequestHeader "X-Planilha-Token", token
    http.send corpo.Read
    resposta = CStr(http.responseText)
    PostarArquivo = CLng(http.Status)
End Function

Private Function TextoParaBytes(ByVal texto As String) As Byte()
    Dim fluxo As Object
    Dim bytes() As Byte
    Set fluxo = CreateObject("ADODB.Stream")
    fluxo.Type = 2
    fluxo.Charset = "utf-8"
    fluxo.Open
    fluxo.WriteText texto
    fluxo.Position = 0
    fluxo.Type = 1
    fluxo.Position = 3
    bytes = fluxo.Read
    fluxo.Close
    TextoParaBytes = bytes
End Function

Private Sub GravarVbs(ByVal caminhoVbs As String, ByVal caminhoPlanilha As String)
    Dim n As Integer
    Dim planilha As String
    planilha = Replace(caminhoPlanilha, """", """""")
    n = FreeFile
    Open caminhoVbs For Output As #n
    Print #n, "On Error Resume Next"
    Print #n, "Dim xl, wb, item, abriu, abriuPasta"
    Print #n, "abriu = False"
    Print #n, "abriuPasta = False"
    Print #n, "Set xl = GetObject(, ""Excel.Application"")"
    Print #n, "If xl Is Nothing Then"
    Print #n, "  Set xl = CreateObject(""Excel.Application"")"
    Print #n, "  xl.Visible = False"
    Print #n, "  xl.DisplayAlerts = False"
    Print #n, "  abriu = True"
    Print #n, "End If"
    Print #n, "For Each item In xl.Workbooks"
    Print #n, "  If LCase(item.FullName) = LCase(""" & planilha & """) Then Set wb = item"
    Print #n, "Next"
    Print #n, "If wb Is Nothing Then"
    Print #n, "  Set wb = xl.Workbooks.Open(""" & planilha & """)"
    Print #n, "  abriuPasta = True"
    Print #n, "End If"
    Print #n, "xl.Run ""EnviarPlanilhaDiaria"""
    Print #n, "If abriuPasta Then wb.Close True"
    Print #n, "If abriu Then xl.Quit"
    Close #n
End Sub

Private Sub Avisar(ByVal mensagem As String)
    Registrar mensagem
    If Application.Visible And Application.UserControl Then
        MsgBox mensagem, vbInformation, "KSS 360"
    End If
End Sub

Private Sub Registrar(ByVal mensagem As String)
    Dim n As Integer
    Dim caminho As String
    On Error Resume Next
    If ThisWorkbook.Path = "" Then Exit Sub
    caminho = ThisWorkbook.Path & "\Envio_kss360.log"
    n = FreeFile
    Open caminho For Append As #n
    Print #n, Format$(Now, "yyyy-mm-dd hh:nn:ss") & " " & mensagem
    Close #n
End Sub
