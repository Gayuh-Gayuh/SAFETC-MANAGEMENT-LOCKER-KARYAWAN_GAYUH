<title>Form Daftar</title>
<html>
<title>Form Daftar</title>
<style>
    /* 
===============================================================================================
==========================================LOGIN.PHP============================================
=============================================================================================== 
*/
    /* Reset */
    * {
        margin: 2px;
        justify-content: center;
        padding: 5px;
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Background */
    body {
        display: flex;
        align-items: center;
        min-height: 100vh;
        background: linear-gradient(200deg, #F7F7F7, #C3C3C3);
    }

    /* Kotak Login */
    .login-container {
        width: 500px;
        height: 500px;
        background: #EBEBEB;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    /* Judul */
    .login-container h1 {
        text-align: center;
        margin-bottom: 15px;
        color: #2a2a2a;
    }

    /* Form */
    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #e9e6e6;
        font-weight: 600;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
        font-size: 15px;
    }

    .form-group input:focus {
        border-color: #4e73df;
        box-shadow: 0 0 8px rgba(78, 115, 223, 0.3);
    }

    /* Tombol */
    .btn-daftar {
        margin-top: 15px;
        border: none;
        border-radius: 8px;
        background: #7167e2;
        color: #FFFFFF;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-daftar:hover {
        transform: translateY(-2px);
        background: #4b449a;

    }

    /* Link */
    .login-footer {
        margin-top: 20px;
        text-align: center;
        font-size: 14px;
    }

    .login-footer a {
        color: #4e73df;
        text-decoration: none;
        font-weight: bold;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    select {
        width: 70px;
        border-radius: 8px;
        background-color: #FFFFFF;
        border: 1px solid #ccc;
        cursor: pointer;
    }

    select:hover {
        width: 70px;
        border-radius: 8px;
        background-color: #EEEEEE;
        border-color: #4e73df;
        box-shadow: 0 0 8px rgba(78, 115, 223, 0.3);
    }
</style>

<div class="login-container" align='center'>
    <form action="proses-daftar.php" method="post">
        <h1>Daftar</h1>
        <div class="form-group">
            <table>
                <tbody>
                    <tr>
                        <td>NPK</td>
                        <td><input name="npk_log" type="text"></td>
                    </tr>
                    <tr>
                        <td>Username</td>
                        <td><input name="username" type="text"></td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td><input name="pass" type="password"></td>
                    </tr>
                    <tr>
                        <td>Role</td>
                        <td>
                            <select name="role">
                                <option value="Employee">USER</option>
                                <option value="Admin">ADMIN</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><input class="btn-daftar" value="Daftar" type="submit"></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">Sudah Punya Akun?<a href="login.php"><b>Login</b></a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>
</div>

</html>