<div class="modal fade" id="modalSignin" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content rounded-4 shadow">
                <div class="modal-header">
                    <h1 class="fw-bold mb-0 fs-2">Авторизация</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <p style="opacity: .65;">Укажите существующий аккаунт SmartShell</p>
                    <p class="error"></p>
                </div>

                <div class="modal-body">
                    <form onsubmit="auth();return false;">
                        <div class="form-login">
                            <label for="floatingInput">Номер телефона</label>
                            <input type="tel" class="form-control login" placeholder="Введите номер телефона">
                        </div>
                        <div class="form-login">
                            <label for="floatingInput">Пароль</label>
                            <input type="password" class="form-control password" placeholder="Введите пароль">
                        </div>
                        <button type='submit' class="w-100 rounded-3 btn btn-lg btn-primary">Авторизоваться</button>
                    </form>
                </div>
        </div>
    </div>
</div>