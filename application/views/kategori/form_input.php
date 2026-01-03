<h3 style="font-weight: 700; font-size:25px;">Tambah Data Kategori</h3>
<?php
echo form_open('kategori/post');
?>
<table class="table table-bordered">
    <tr><td width='250'>Nama Kategori</td>
    <td><input type="text" class="form-control" name="kategori" placeholder="kategori">
    </td></tr>
    <tr><td colspan="2"><button type="submit" class="btn btn-info btn-sm" name="submit">Simpan</button>
    <?php echo anchor('kategori','Kembali',array('class'=>'btn btn-danger btn-sm'))?></td></tr>
</table>
</form>