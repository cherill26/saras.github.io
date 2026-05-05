<?php
    include '../config/koneksi.php';

    $sql = "SELECT * FROM tbl_petugas";

    $query= mysqli_query($conn, $sql);
?>

 <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Petugas</h1>
        <button class="btn btn-success btn-sm btn-icon-split" data-toggle="modal" data-target="#petugasModal">
            <span class="icon text-white-50"><i class="fas fa-user-plus"></i></span>
            <span class="text">Tambah Petugas</span>
        </button>
    </div>


 <div class="modal fade" id="petugasModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Tambah Petugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="tambah_petugas.php" method="POST">
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-dark" for="nama_petugas">Nama Petugas
                                :</label> 
                            <input type="text" name="nama_petugas" class="form-control" id="nama_petugas" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-dark" for="username">username
                                :</label>
                            <input type="text" name="username" class="form-control" id="username" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-dark" for="password">password
                                :</label>
                            <input type="passsword" name="password" class="form-control" id="password" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-dark" for="telp"> No Telp
                                :</label>
                            <input type="number" name="telp" class="form-control" id="telp" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-dark" for="level"> Level
                                :</label>
                            <select name="level">
                                <option value="admin">admin</option>
                                <option value="petugas">petugas
                                </option>
                            </select>

                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="tambah_petugas" class="btn btn-primary">Tambah</button>
                </div>
                </form>
            </div>
        </div>
    </div>

<!-- DataTables Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Admin - Petugas</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered display nowrap" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Level</th>
                    </tr>
                </thead>
                <tbody>
                     <?php
                        $no = 1;
                        while ($data = mysqli_fetch_array($query)):
                        ?>
                </tbody>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?=$data['username'] ?></td>
                        <td><?=$data['password'] ?></td>
                        <td><?=$data['level'] ?></td>
                    </tr>

                </tbody>
                <?php endwhile?>
            </table>

        </div>
    </div>
</div>