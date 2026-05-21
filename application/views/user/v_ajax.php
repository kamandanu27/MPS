
   <script type="text/javascript">

      $(document).on("click",".btnhapus",function(){
         var id =$(this).attr("data-id");
         Swal.fire({
            title: "Alerta!",
            text: "Ita-boot hakarak hamoos dadus ida-ne'e?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Hapus!"
         }).then((result) => {
         if (result.isConfirmed) {
            window.location = "<?= base_url() ?>user/delete/"+id;
         }else {
            swal.fire("Cancelled", "Batal :)", "error");
         }
         });

      });
      

   </script>