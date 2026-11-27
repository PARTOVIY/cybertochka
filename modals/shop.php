<div class="modal fade" id="balance" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Магазин</h5>
                <div class="form-floating">
                    <div class="dropdown serverlist">
                        <button class="btn btn-outline-light dropdown-toggle select_content selectserver" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            Выберите сервер
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton1" id="serverlist">
                        </ul>
                    </div>
                </div>
            </div>
            <hr>
            <div class="modal-body">
                <div class="form-floating">
                    <input name="steamidinput" type="number" class="form-control" id="floatingInput" placeholder="STEAMID">
                    <label for="floatingInput">STEAMID</label>
                </div>
                <div class="form-floating mt-3 donatelistform" hidden>
                    <div class="dropdown donatelist">
                        <button name="sumbill" class="btn btn-outline-light dropdown-toggle select_content selectdonate" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            Выберите донат-услугу
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark donatelistmain" aria-labelledby="dropdownMenuButton1">
                        </ul>
                    </div>
                    <button class="btn btn-outline-light infodonate" type="button" data-bs-toggle="collapse" data-bs-target="#commands" aria-expanded="false" aria-controls="commands" hidden><img id="infoarrow" src="image/arrowdown.png"/></button>
                </div>
                <div class="collapse infodonateblock" id="commands">
                    <div class="card card-body infodonatewindow">
                    </div>
                </div>
            </div>
            <hr>
            <div class="modal-footer">
                <button class="btn btn-success payment" disabled="disabled" data-bs-toggle="modal" data-bs-target="#userrules">Перейти к оплате</button>
            </div>
        </div>
    </div>
</div>