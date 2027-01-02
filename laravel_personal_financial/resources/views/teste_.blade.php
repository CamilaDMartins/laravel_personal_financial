<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataTable Responsivo</title>

    {{-- Bootstrap 5 + DataTables + Responsive CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css">

    <style>
        /* Garante que a seta da primeira coluna fique clicável e alinhada */
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control,
        table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control {
            cursor: pointer;
            position: relative;
        }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Usuários</h5>
            </div>
            <div class="card-body">
                <table id="tabela-usuarios" class="table table-striped table-bordered nowrap w-100">
                    <thead>
                        <tr>
                            {{-- Coluna exclusiva para a seta de expansão --}}
                            <th class="dtr-control"></th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Cidade</th>
                            <th>Perfil</th>
                            <th>Criado em</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios ?? [] as $usuario)
                            <tr>
                                <td class="dtr-control"></td>
                                <td>{{ $usuario->nome }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->telefone }}</td>
                                <td>{{ $usuario->cidade }}</td>
                                <td>{{ $usuario->perfil }}</td>
                                <td>{{ optional($usuario->created_at)->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- jQuery + Bootstrap 5 + DataTables + Responsive JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js"></script>

    <script>
        $(function () {
            $('#tabela-usuarios').DataTable({
                responsive: {
                    details: {
                        type: 'column',
                        target: 'td.dtr-control' // Dispara apenas ao clicar na seta da 1ª coluna
                    }
                },
                columnDefs: [
                    {
                        className: 'dtr-control',
                        orderable: false,
                        searchable: false,
                        targets: 0
                    }
                ],
                order: [[1, 'asc']], // Ordena pela coluna "Nome" (índice 1)
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/pt-BR.json'
                }
            });
        });
    </script>
</body>
</html>
