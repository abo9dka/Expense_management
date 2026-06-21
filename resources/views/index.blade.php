<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"

        content="width=device-width, initial-scale=1.0">

    <title>إدارة المصاريف</title>

    <link rel="stylesheet"

        href="{{ asset('css/index.css') }}">

    <link rel="stylesheet"

        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>

<body>

    <div class="container">

        <header class="header">

            <div>

                <h1>

                    <i class="fa-solid fa-wallet"></i>

                    إدارة المصاريف

                </h1>

                <p>

                    تابع جميع مصاريفك بسهولة

                </p>

            </div>

            <a href="/create"

                class="add-btn">

                <i class="fa-solid fa-plus"></i>

                إضافة مصروف

            </a>

        </header>


        <section class="stats">

            <div class="stat-card"
                onclick="filterCurrency('USD')">

                <i class="fa-solid fa-dollar-sign"></i>

                <h2>{{ number_format($totalUSD) }}</h2>

                <p>إجمالي الدولار</p>

            </div>

            <div class="stat-card"
                onclick="filterCurrency('SYP')">

                <i class="fa-solid fa-money-bill-wave"></i>

                <h2>{{ number_format($totalSYP) }}</h2>

                <p>إجمالي الليرة</p>

            </div>

            <div class="stat-card">

                <i class="fa-solid fa-receipt"></i>

                <h2>{{ count($expenses) }}</h2>

                <p>عدد المصاريف</p>

            </div>

        </section>


        <section class="filter-section">

            <h3>

                <i class="fa-solid fa-filter"></i>

                فلترة حسب التصنيف

            </h3>

            <div class="filters">

                <button class="filter-btn active"

                    onclick="filterExpenses('all')">

                    الكل

                </button>

                @foreach($types as $type)

                <button class="filter-btn"

                    onclick="filterExpenses('{{ $type->type }}')">

                    {{ $type->type }}

                </button>

                @endforeach

            </div>

        </section>


        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>العنوان</th>

                        <th>المبلغ</th>

                        <th>العملة</th>

                        <th>التصنيف</th>

                        <th>التاريخ</th>

                        <th>الإجراءات</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($expenses as $e)

                    <tr
                        data-type="{{ $e->type }}"
                        data-currency="{{ $e->currency }}">

                        <td>

                            {{ $e->title }}

                        </td>

                        <td>
                            {{ number_format($e->amount) }}
                        </td>

                        <td>
                            {{ $e->currency }}

                        </td>

                        <td>

                            {{ $e->type }}

                        </td>

                        <td>

                            {{ $e->date }}

                        </td>

                        <td>

                            <div class="actions">

                                <a href="/edit/{{ $e->id }}"

                                    class="edit">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                <form method="POST"

                                    action="/delete/{{ $e->id }}">

                                    @csrf

                                    @method('DELETE')

                                    <button class="delete">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>


    <script>
        function filterExpenses(type) {

            const rows =

                document.querySelectorAll(

                    'tbody tr'

                );

            const buttons =

                document.querySelectorAll(

                    '.filter-btn'

                );

            buttons.forEach(btn => {

                btn.classList.remove(

                    'active'

                );

            });

            event.target.classList.add(

                'active'

            );

            rows.forEach(row => {

                if (

                    type === 'all'

                    ||

                    row.dataset.type === type

                ) {

                    row.style.display = '';

                } else {

                    row.style.display = 'none';

                }

            });

        }

        function filterCurrency(currency) {

            const rows =
                document.querySelectorAll(
                    'tbody tr'
                );

            rows.forEach(row => {

                if (
                    row.dataset.currency === currency
                ) {

                    row.style.display = '';

                } else {

                    row.style.display = 'none';

                }

            });

        }
    </script>

</body>

</html>