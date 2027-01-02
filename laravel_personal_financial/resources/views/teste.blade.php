@extends('layouts.pagina')

@section('form')

<form class="row g-3" method="GET" action="{{ route('teste') }}" >  

  <div class="col-auto">
    <input
        value="{{ $first_date }}"
        type="date"
        class="form-control"
        id="first_date"
        name="first_date"
        min="1900-01-01"
        max="2050-12-31"
    />
  </div>
  <div class="col-auto">
    <input
        value="{{ $last_date }}"
        type="date"
        class="form-control"
        id="last_date"
        name="last_date"
        min="1900-01-01"
        max="2050-12-31"
    />
  </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-dark mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
            </svg>
            Buscar
        </button>
    </div>
    <div class="col-auto">
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modal_adicionar_entrada">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
            </svg>
            Entrada
        </button>
    </div>
    <div class="col-auto">
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modal_adicionar_saida">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
            </svg>
            Saída
        </button>
    </div>
</form>

@endsection

@section('content')

<table id="tabela" class="table table-striped nowrap">
		<thead>
			<tr>                
                <th>Entrada</th>
                <th>Teste</th>
				<th>Vencimento</th>
                <th>Pagamento</th>
                <th>Categoria</th>
                <th>Valor</th>
                <th>Descrição</th>
                <th>Obs.</th>
                <th>Parcela</th>
			</tr>
		</thead>
		<tbody>
            @foreach ($financeiro as $f)

            @php
                $rowClass = $f->income?'table-success':'table-danger';
                $textClass = $f->test?'text-danger':'';
            @endphp

			<tr @class([$rowClass]) >                
                <td @class([$textClass])>
                    @if ($f->income)
                        @include('components.icons.thumbs_up')
                    @else
                        @include('components.icons.thumbs_down')
                    @endif
                </td>
                <td @class([$textClass])>
                    @if ($f->test)
                        @include('components.icons.magic')
                    @endif
                </td>
				<td @class([$textClass])>{{ $f->due_date?->format('d/m/Y') }}</td>
                <td @class([$textClass])>{{ $f->paid_date?->format('d/m/Y H:i:s') }}</td>
                <td @class([$textClass])>{{ $f->category_name ?? '-' }}</td>
                <td @class([$textClass])>{{ number_format((float) $f->amount, 2, ',', '.') }}</td>
                <td @class([$textClass])>{{ $f->description }}</td>
                <td @class([$textClass])>{{ $f->notes }}</td>
                <td @class([$textClass])>{{ $f->installment .' / '. $f->installment_numbers }}</td>
            </tr>	
            @endforeach		
		</tbody>
	</table>

<!-- Modal -->
<div class="modal modal-xxl fade" id="modal_adicionar_saida" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h1 class="modal-title fs-5 text-light" id="exampleModalLabel">Adicionar Saída</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('expense-create') }}" method="POST">  
            @csrf
            <div class="row g-3">
                <div class="col-lg-3 col-sm-12">
                    <label for="category_id" class="form-label">Categoria</label>                    
                    <select class="form-select" id="category_id">
                        <option selected>----------</option>
                        @foreach ($categories_expense as $category)
                            <option value="{{ $category->id }}" >
                                {{ $category->description }}
                            </option>
                        @endforeach
                    </select>
                </div>                
            </div>
            <div class="row g-3 mt-1">
                <div class="col-lg-10 col-sm-12">
                    <label for="description" class="form-label">Descrição</label>
                    <input type="text" class="form-control" id="description" placeholder="" />
                </div>
                <div class="col-lg-2 col-sm-12">
                    <label for="installment_numbers" class="form-label">Nº de parcelas</label>
                    <input type="number" class="form-control" id="installment_numbers" placeholder="" value="1" />
                </div>    
            </div>       
            <div class="row g-3 mt-1">
                <div class="col-lg-3 col-sm-12">
                    <label for="paid_date" class="form-label">Data do pagamento</label>
                    <input
                        type="date"
                        class="form-control"
                        id="paid_date"
                        name="paid_date"
                        min="1900-01-01"
                        max="2050-12-31"
                    />
                </div>
                <div class="col-lg-3 col-sm-12">
                    <label for="due_date" class="form-label">Data de vencimento</label>
                    <input
                        type="date"
                        class="form-control"
                        id="due_date"
                        name="due_date"
                        min="1900-01-01"
                        max="2050-12-31"
                    />
                </div>
            </div>         
            <div class="row g-3 mt-1">
                <div class="col-lg-12 col-sm-12">
                    <label for="notes" class="form-label">Observações</label>
                    <textarea rows=5 class="form-control" id="notes" >

                    </textarea>
                </div>
            </div>
        </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success">Salvar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-xxl fade" id="modal_adicionar_entrada" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success">
        <h1 class="modal-title fs-5 text-light" id="exampleModalLabel">Adicionar Entrada</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('income-create') }}" method="POST">  
            @csrf
            <div class="row g-3">
                <div class="col-lg-3 col-sm-12">
                    <label for="category_id" class="form-label">Categoria</label>                    
                    <select class="form-select" id="category_id">
                        <option selected>----------</option>
                        @foreach ($categories_income as $category)
                            <option value="{{ $category->id }}" >
                                {{ $category->description }}
                            </option>
                        @endforeach
                    </select>
                </div>                
            </div>
            <div class="row g-3 mt-1">
                <div class="col-lg-10 col-sm-12">
                    <label for="description" class="form-label">Descrição</label>
                    <input type="text" class="form-control" id="description" placeholder="" />
                </div>
                <div class="col-lg-2 col-sm-12">
                    <label for="installment_numbers" class="form-label">Nº de parcelas</label>
                    <input type="number" class="form-control" id="installment_numbers" placeholder="" value="1" />
                </div>    
            </div>       
            <div class="row g-3 mt-1">
                <div class="col-lg-3 col-sm-12">
                    <label for="paid_date" class="form-label">Data do pagamento</label>
                    <input
                        type="date"
                        class="form-control"
                        id="paid_date"
                        name="paid_date"
                        min="1900-01-01"
                        max="2050-12-31"
                    />
                </div>
                <div class="col-lg-3 col-sm-12">
                    <label for="due_date" class="form-label">Data de vencimento</label>
                    <input
                        type="date"
                        class="form-control"
                        id="due_date"
                        name="due_date"
                        min="1900-01-01"
                        max="2050-12-31"
                    />
                </div>
            </div>         
            <div class="row g-3 mt-1">
                <div class="col-lg-12 col-sm-12">
                    <label for="notes" class="form-label">Observações</label>
                    <textarea rows=5 class="form-control" id="notes" >

                    </textarea>
                </div>
            </div>
        </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success">Salvar</button>
      </div>
    </div>
  </div>
</div>
@endsection

