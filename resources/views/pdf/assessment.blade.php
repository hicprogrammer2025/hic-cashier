<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Assessment Slip</title>
    <style>

        @page {
            size: A4;
            margin: auto;
        }

        body {
            margin: auto;
            padding: 50px 100px 0 100px;
        }
        .w-full {
            width: 100%;
        }

        .w-half {
            width: 50%;
        }

        .w-3_4 {
            width: 75%;
        }

        .container {
            border: 1px solid black;
            background: #f1f1f1;
        }

        .department-header {
            font-weight: 700;
            background-color: yellow;
        }

        .payment-options {
            font-weight: 700;
        }

        .text-red {
            color: red;
        }

        .text-blue {
            color: rgb(17, 132, 209);
        }

        .name-highlight {
            color: red;
            font-weight: 700;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <img style="position:  absolute; top: 50; left: 100;" src="{{ public_path('hiclogo.png') }}" alt="HIC Logo" width="60" />
        <center>
            <p>HOLY INFANT COLLEGE OF TACLOBAN CITY, INC.</p>
            <p><i>Tacloban City</i></p>
            <h4 class="department-header">{{ $department }}</h4>
        </center>
        <table class="w-full">
            <tr>
                <td class="w-half"><span class="name-highlight">{{ $last_name }}</span></td>
                <td class="w-half"><span class="name-highlight">{{ $first_name }}</span></td>
            </tr>
            <tr>
                <td class="w-half">{{ $program . ' - ' . $yearLevel }}</td>
                <td class="w-half">{{ $semester === 'SUMMER' ? $semester : ($semester . ' ' . 'SEMESTER') . ', '. $academic_year }}</td>
            </tr>
            <tr>
                <td>
                    <b>Accounts for</b>
                </td>
            </tr>

        </table>
        <table class="w-full">
            <tr>
                <td>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <span>School Fee&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>{{ $accounts_for }}</b></span>
                </td>
                <td><b>{{ $amount }}</b></td>
            </tr>
        </table>
        <br>
        <br>
        <br>
        <table class="w-full">
            <tr>
                <td class="w-3_4"><b>TOTAL AMOUNT DUE</b></td>
                <td>
                    <span>________________</span><br>
                    <p><b>{{ $amount }}</b></p>
                    <span>________________</span><br>
                    <span>________________</span><br>
                </td>
            </tr>
        </table>
        <div class="w-full payment-options">
            <p>Payment Options:</p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;1. Cashier's Office HOLY INFANT COLLEGE OF TACLOBAN CITY INC</p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;2. Bank of the Philippine Islands(BPI). <br>
                <span class="text-red">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Account Name: HOLY INFANT COLLEGE OF
                    TACLOBAN CITY INC</span> <br>
                <span class="text-red">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Account Number: 1123-2454-11</span>
            </p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;3. Palawan Express Padala <br>
                <span class="text-red">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Receiver's Name: SR MARY ROSE V.
                    VILLEGAS RSM</span> <br>
                <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Contact Numbers: 0967-563-92-39 / 0917-324-9314</span>
            </p>

            <p>Procedure to be followed after depositing/remitting the payment of School Fees:</p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;1. <span class="text-red">Write the following information on the validated
                    Deposit Slip or Remittance Receipt</span> <br>
                <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Name of student: ________________</span> <br>
                <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Course/Program and Year Level: _______________</span>
            </p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;3. <span class="text-blue">Scan or take a clear snapshot/screenshot of your
                    deposit slip or remittance <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; receipt and send it to:

                    <span class="text-red">rosevillegasrsm@holyinfantcollege.edu.ph(Finance Officer)</span></span><br>
                <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="text-blue">You may also send it
                        via:</span> <br>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                        class="text-red">Email Address: hiccashier_2020@yahoo.com</span> <br>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                        class="text-red">FB Messenger: HIC Cashier</span>
                </span>
            </p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;3. Once your payment is verified, Official receipt will be issued and will be
                sent<br>
                <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; to your LMS Account via Outlook or Microsoft
                    Teams/Email Address/FB Messenger.</span>
            </p>
        </div>
    </div>
</body>

</html>
