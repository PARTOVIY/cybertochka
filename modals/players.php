<div class="modal fade" id="playerslist" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Никнейм</th>
                            <th scope="col">Время на сервере</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($playersmon as $k => $v) { ?>
                            <tr>
                                <th scope="row"><?php echo $v['Id'] + 1 ?></th>
                                <td><?php echo $v['Name'] ?></td>
                                <td><?php echo $v['TimeF'] ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>