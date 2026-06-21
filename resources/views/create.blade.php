<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>إضافة مصروف</title>

    <link rel="stylesheet" href="{{ asset('css/create.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

</head>

<body>

    <div class="form-page">

        <div class="form-card">

            <!-- Header -->

            <div class="form-header">

                <i class="fa-solid fa-wallet"></i>

                <h1>إضافة مصروف جديد</h1>

                <p>قم بإدخال بيانات المصروف بشكل صحيح</p>

            </div>

            <!-- Form -->

            <form method="POST" action="/store">

                @csrf

                <div class="form-group">

                    <label>عنوان المصروف</label>

                    <div class="input-icon">

                        <i class="fa-solid fa-pen"></i>

                        <input type="text" name="title" placeholder="مثال: طيان و بلوك">

                    </div>

                </div>

                <div class="form-group">

                    <label>المبلغ</label>

                    <div class="input-icon">

                        <i class="fa-solid fa-coins"></i>

                        <input type="text"
                            id="amount"
                            name="amount"
                            placeholder="0">

                    </div>

                </div>

                <div class="grid-2">

                    <div class="form-group">

                        <label>العملة</label>

                        <div class="input-icon">

                            <i class="fa-solid fa-money-bill"></i>

                            <select name="currency">

                                <option value="USD">دولار أمريكي</option>

                                <option value="SYP">ليرة سورية</option>

                            </select>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>التصنيف</label>

                        <div class="input-icon">

                            <i class="fa-solid fa-tag"></i>

                            <input type="text" name="type" placeholder="... مثال طيان و بلوك ">

                        </div>

                    </div>

                </div>

                <div class="form-group">

                    <label>التاريخ</label>

                    <div class="input-icon">

                        <i class="fa-solid fa-calendar"></i>

                        <input type="date" name="date">

                    </div>

                </div>

                <button type="submit" class="submit-btn">

                    <i class="fa-solid fa-floppy-disk"></i>

                    حفظ المصروف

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
    </script>
</body>

</html>