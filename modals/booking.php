<?php 
$date = new DateTimeImmutable()
?>
<div class="modal fade" id="modalBooking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
                <div class="modal-header">
                    <h1>Бронирование</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <p class='warning'>Внимательно заполняйте поля! <span>Отменить бронь можно только через администратора.</span></p>
                </div>

                <div class="modal-body">
                    <div class="leftsidebooking">
                        <div class="inputsbooking">
                            <div class="form-booking">
                                <label for="floatingInput">Дата брони</label>
                                <input type="date" class="form-control datebooking" placeholder="Дата брони" min="<?php echo $date->format('Y-m-d'); ?>" value="<?php echo $date->format('Y-m-d'); ?>">
                            </div>
                            <div class="form-booking">
                                <label for="floatingInput">Время начала брони</label>
                                <input type="time" class="form-control timebooking" placeholder="Время начала брони" value="<?php echo $date->format('H:i'); ?>">
                            </div>
                            <div class="form-booking">
                                <label for="floatingInput">Длительность, ч</label>
                                <input type="number" class="form-control duractionbooking" placeholder="..." value="1">
                            </div>
                        </div>
                        <p class="error"></p>
                        <div class="historybooking">
                        </div>
                    </div>
                    <div class="rightsidebooking">
                        <div class="hostselect">
                            <div class="bookingHostInfo"><span class="bookingHostGroup"><img src="" class="bookingHostImage"></span><span class="bookingHostTime"></span></div>
                            <div class="bookingHostPlace"></div>
                        </div>
                        <hr />
                        <div class="moreinfo">
                            <p>Начало брони</p><p class="datebooking"><?php echo $date->format('d.m.Y H:i'); ?></p>
                            <p>Конец брони</p><p class="endbooking"><?php echo $date->modify('+ 1 hour')->format('d.m.Y H:i'); ?></p>
                            <p>Длительность</p><p class="duractionbooking">1 час</p>
                        </div>
                        <textarea class="moreinfo" placeholder="Дополнительная информация"></textarea>
                        <button class="w-100 rounded-3 btn btn btn-primary bookingsubmit" onclick='booking(this)'>Забронировать <span class="spinner-border spinner-booking spinner-border-sm" role="status" aria-hidden="true" hidden></span></button>
                    </div>
                </div>
        </div>
    </div>
</div>