<h3 style="font-weight: 700; font-size:25px;">Tambah Data Operator</h3>
<?php
echo form_open('operator/post');
?>
<table class="table table-bordered">
    <tr><td width="250">Nama Lengkap</td>
    <td><input type="text" class="form-control" name="nama" placeholder="Nama Lengkap">
    </td></tr>
    <tr><td>Username</td>
    <td><input type="text" class="form-control" name="username" placeholder="Username">
    </td></tr>
    <tr><td>Password</td>
    <td><input type="password" class="form-control" name="password" placeholder="Password">
    </td></tr>
    <tr><td colspan="2"><button type="submit" class="btn btn-info btn-sm" name="submit">Simpan</button>
    <?php echo anchor('operator','Kembali',array('class'=>'btn btn-danger btn-sm'))?></td></tr>
</table>
</form>