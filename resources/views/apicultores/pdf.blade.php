<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Apicultores</title>
    <style>
        body{font-family: DejaVu Sans, sans-serif}
        table{width:100%;border-collapse:collapse}
        th,td{border:1px solid #ddd;padding:8px}
        th{background:#f4f4f4}
    </style>
</head>
<body>
    <h2>Relatório de Apicultores</h2>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Endereço</th>
            </tr>
        </thead>
        <tbody>
            @foreach($apicultores as $a)
                <tr>
                    <td>{{ $a->nome }}</td>
                    <td>{{ $a->telefone }}</td>
                    <td>{{ optional($a->endereco)->logradouro }} - {{ optional($a->endereco)->cidade }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
