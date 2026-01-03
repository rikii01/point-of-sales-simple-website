    <h3 style="font-weight: 700; font-size:25px;">Laporan Transaksi</h3>

    <?php
    echo form_open('transaksi/laporan');
    ?>

    <table class="table table-bordered">
        <tr><td>
            <div class="col-sm-2"><input type="text" name="tanggal1" class="form-control" placeholder="tanggal mulai"></div>
            <div class="col-sm-2"><input type="text" name="tanggal2" class="form-control" placeholder="tanggal selesai"></div>
        </td></tr>
        <tr><td><button class="btn btn-info btn-sm" type="sumbit" name="submit">Proses</button></td></tr>
    </table>
    </form>
    <hr>


    <table class="table table-bordered">
        <tr class="info">
            <th>No</th>
            <th>Tanggal Transaksi</th>
            <th>Operator</th>
            <th>Total Transaksi</th>
        </tr>
        <?php
        $no=1;
        $total=0;
        foreach ($record->result() as $r)
        {
            echo "<tr>
            <td width='20'>$no</td>
            <td width='200'>$r->tanggal_transaksi</td>
            <td>$r->nama_lengkap</td>
            <td width='250'>$r->total</td>
            </tr>";
            $no++; 
            $total=$total+$r->total;
        }
        ?>
        <tr><td colspan="3">Total</td><td><?php echo $total;?></td></tr>
    </table>