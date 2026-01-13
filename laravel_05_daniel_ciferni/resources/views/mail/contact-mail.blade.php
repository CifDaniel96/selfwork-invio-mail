<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Conferma Prenotazione</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" style="background:#ffffff; padding:30px; border-radius:8px;">
                    
                    <tr>
                        <td align="center">
                            <h1 style="color:#222;">Prenotazione confermata</h1>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p>Ciao <strong>{{ $username }}</strong>,</p>

                            <p>
                                grazie per aver prenotato da <strong>Sapori di Casa</strong>.
                                Abbiamo ricevuto la tua richiesta e ti contatteremo al più presto.
                            </p>

                            <p><strong>Riepilogo:</strong></p>
                            <ul>
                                <li>Email: {{ $useremail }}</li>
                                <li>Messaggio: {{ $usermessage }}</li>
                            </ul>

                            <p>
                                A presto,<br>
                                <strong>Sapori di Casa</strong>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
