<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Apicultores</title>
    <style>table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:6px}</style>
</head>
<body>
    <h1>Relatório de Apicultores</h1>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Colmeias</th>
            </tr>
        </thead>
        <tbody>
            @foreach($apicultores as $a)
                <tr>
                    <td>{{ $a->nome }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->telefone }}</td>
                    <td>{{ $a->colmeias_count ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
