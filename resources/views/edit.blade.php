<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تعديل المصروف</title>

    <link rel="stylesheet" href="{{ asset('css/edite.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>

<body>

    <div class="form-page">

        <div class="form-card">

            <!-- Header -->

            <div class="form-header">

                <i class="fa-solid fa-pen-to-square"></i>

                <h1>تعديل المصروف</h1>

                <p>قم بتحديث بيانات المصروف</p>

            </div>

            <!-- Form -->

            <form method="POST" action="/update/{{ $expense->id }}">

                @csrf

                @method('PUT')

                <div class="form-group">

                    <label>عنوان المصروف</label>

                    <div class="input-icon">

                        <i class="fa-solid fa-pen"></i>

                        <input type="text"

                            name="title"

                            value="{{ $expense->title }}">

                    </div>

                </div>

                <div class="form-group">

                    <label>المبلغ</label>

                    <div class="input-icon">

                        <i class="fa-solid fa-coins"></i>

                        <input type="text"
                            id="amount"
                            name="amount"
                            value="{{ $expense->amount }}"
                            </div>

                    </div>

                    <div class="grid-2">

                        <div class="form-group">

                            <label>العملة</label>

                            <div class="input-icon">

                                <i class="fa-solid fa-money-bill"></i>

                                <select name="currency">

                                    <option value="USD"

                                        {{ $expense->currency=='USD' ? 'selected':'' }}>

                                        دولار أمريكي

                                    </option>

                                    <option value="SYP"

                                        {{ $expense->currency=='SYP' ? 'selected':'' }}>

                                        ليرة سورية

                                    </option>

                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <label>التصنيف</label>

                            <div class="input-icon">

                                <i class="fa-solid fa-tag"></i>

                                <input type="text"

                                    name="type"

                                    value="{{ $expense->type }}">

                            </div>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>التاريخ</label>

                        <div class="input-icon">

                            <i class="fa-solid fa-calendar"></i>

                            <input type="date"

                                name="date"

                                value="{{ $expense->date }}">

                        </div>

                    </div>

                    <button type="submit" class="submit-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        تحديث المصروف

                    </button>

            </form>

        </div>

    </div>
    <script>
        const amount = document.getElementById('amount');

        amount.addEventListener('input', function() {

            let value = this.value.replace(/\D/g, '');

            if (value === '') {

                this.value = '';

                return;

            }

            this.value = Number(value).toLocaleString();

        });

        document.querySelector('form')

            .addEventListener('submit', function() {

                amount.value = amount.value.replace(/,/g, '');

            });
    </script>
</body>

</html>