<h3 style="font-weight: 700; font-size:25px;">Tambah Data Barang</h3>
<?php
echo form_open('barang/post');
?>
<table class="table table-bordered">
    <tr><td width="250">Nama Barang</td>
        <td><input type="text" class="form-control" name="nama_barang" placeholder="nama barang"></td></tr>
    <tr><td>kategori</td><td>
        <select name="kategori" class="form-control">
            <?php
            foreach ($kategori as $k)
            {
                echo "<option value='$k->kategori_id'>$k->nama_kategori</option>";
            }
            ?>
            </select></td></tr>
    <tr><td>Harga</td>
        <td><input type="text" class="form-control" name="harga" placeholder="Harga">
        </td></tr>
    <tr><td colspan="2"><button type="submit" class="btn btn-info btn-sm" name="submit">Simpan</button>
    <?php echo anchor('barang','Kembali',array('class'=>'btn btn-danger btn-sm'))?></td></tr>
</table>
</form>