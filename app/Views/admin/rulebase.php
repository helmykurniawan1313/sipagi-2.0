<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>


<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <h4 class="page-title float-left">RULEBASE</h4>



                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <!-- end row -->
            <div class="row">
                <div class="col-12">
                    <div class="card-box table-responsive">
                        <h4 class="m-t-0 title">Data Rulebase</h4>


                        <table class="table table-bordered table-hover table-striped">
                            <tr>
                                <th width="1%" class="text-center">No</th>
                                <th>Penyakit</th>
                                <?php


                                foreach ($gejala as $row_gejala) :
                                ?>
                                    <th width="1%" class="text-center"><?php echo $row_gejala['kd_gejala'] ?></th>
                                <?php
                                endforeach;
                                // }
                                ?>
                                <th width="1%" class="text-center">OPSI</th>
                            </tr>
                            <?php
                            $no = 1;


                            foreach ($penyakit as $row_penyakit) :
                                $a = $row_penyakit['kd_penyakit'];


                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++ ?></td>
                                    <td>(<?php echo $row_penyakit['kd_penyakit'] ?>) <?php echo $row_penyakit['nama_penyakit'] ?></td>

                                    <?php
                                    // $g = mysqli_query($koneksi, "select * from gejala");
                                    // while ($ge = mysqli_fetch_array($g)) {

                                    //foreach ($rules as $rule) :
                                    foreach ($gejala as $row_gejala) :
                                        $b = $row_gejala['kd_gejala'];
                                        $db = \Config\Database::connect();
                                        $rules = $db->query("select * from rulebase where kd_penyakit='$a' and kd_gejala='$b'")->getResultArray();
                                    ?>
                                        <?php foreach ($rules as $rule) :
                                        ?>
                                            <td style="width: 1%" class="text-center">

                                                <?= $rule['nilai_cf']
                                                ?>

                                            </td>
                                        <?php endforeach;
                                        ?>
                                    <?php endforeach; ?>

                                    <td>
                                        <a class="btn btn-sm btn-primary" href="/AdminRulebase/edit/<?php echo $row_penyakit['id_penyakit']; ?>"><i class="fa fa-wrench"></i></a>
                                    </td>

                                </tr>
                            <?php endforeach;
                            ?>
                        </table>
                    </div>
                </div>
            </div>
            <!-- end row -->


        </div> <!-- container -->

    </div> <!-- content -->
    <?= $this->endSection(); ?>
    <div class="row">
        <div class="col-12">
            <div class="card-box table-responsive">
                <h4 class="m-t-0 title">Data Rulebase</h4>

                <?php if (session()->getFlashdata('pesan')) : ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <?php echo session()->getFlashdata('pesan'); ?>
                    </div>






                <?php endif; ?>
                <?php
                $db = \Config\Database::connect();
                $query = $db->query("SELECT * FROM rulebase INNER JOIN penyakit ON 
                                rulebase.kd_penyakit=penyakit.kd_penyakit 
                                INNER JOIN gejala ON rulebase.kd_gejala = gejala.kd_gejala");
                foreach ($query->getResult('array') as $r) : ?>
                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <div class="row">
                            <div class="ml-auto mr-3">
                                <a href="/AdminRulebase/tambah" class="btn btn-primary w-lg mb-4 "><i class="mdi mdi-plus"></i>Tambah Rulebase </a>
                            </div>
                        </div>
                        <thead>
                            <tr>

                                <th>Penyakit</th>
                                <th><?= $r['kd_penyakit']; ?></th>
                                <!-- <th>Gejala</th>
                                        <th>Nilai CF</th> -->
                                <th>Ubah</th>
                                <!-- <th>Hapus</th> -->

                            </tr>
                        </thead>


                        <tbody>


                            <tr>


                                <td>(<?= $r['kd_penyakit']; ?>) <?= $r['nama_penyakit']; ?> </td>

                                <td>(<?= $r['kd_gejala']; ?>) <?= $r['nama_gejala']; ?> </td>
                                <td><?= $r['nilai_cf']; ?> </td>
                                <td><a href="/AdminRulebase/edit/<?= $r['id_rulebase']; ?>" class="btn btn-warning">Edit</a></td>

                                <td>
                                    <form action="/AdminRulebase/<?= $r['id_rulebase']; ?>" method="post" onclick="return confirm('Apakah Anda yakin?');">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="_method" value="delete">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>


                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
    <!-- end row -->


</div> <!-- container -->

</div> <!-- content -->