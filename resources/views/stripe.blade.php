<!DOCTYPE html>
<html>

<head>
    <title>Stripe Test Payment</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>
    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="/stripe/payment" method="POST" id="payment-form">
        @csrf
        <button id="payButton">ادفع الآن $10</button>
    </form>

    <script>
        const stripe = Stripe('{{ env('STRIPE_KEY') }}');

        const payButton = document.getElementById('payButton');
        payButton.addEventListener('click', async (e) => {
            e.preventDefault();

            const {
                error,
                token
            } = await stripe.createToken('card', {
                number: '4242424242424242',
                exp_month: 12,
                exp_year: 2025,
                cvc: '123',
            });

            if (error) {
                alert(error.message);
            } else {
                let form = document.getElementById('payment-form');
                let hidden = document.createElement('input');
                hidden.setAttribute('type', 'hidden');
                hidden.setAttribute('name', 'stripeToken');
                hidden.setAttribute('value', token.id);
                form.appendChild(hidden);
                form.submit();
            }
        });
    </script>
</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <title>Stripe Test Payment</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>
    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="/stripe/payment" method="POST" id="payment-form">
        @csrf
        <button id="payButton">ادفع الآن $10</button>
    </form>

    <script>
        const stripe = Stripe('{{ env('STRIPE_KEY') }}');

        const payButton = document.getElementById('payButton');
        payButton.addEventListener('click', async (e) => {
            e.preventDefault();

            const {
                error,
                token
            } = await stripe.createToken('card', {
                number: '4242424242424242',
                exp_month: 12,
                exp_year: 2025,
                cvc: '123',
            });

            if (error) {
                alert(error.message);
            } else {
                let form = document.getElementById('payment-form');
                let hidden = document.createElement('input');
                hidden.setAttribute('type', 'hidden');
                hidden.setAttribute('name', 'stripeToken');
                hidden.setAttribute('value', token.id);
                form.appendChild(hidden);
                form.submit();
            }
        });
    </script>
</body>

</html>
