 <!-- BEGIN: Footer-->
 <footer class="footer footer-static footer-light">
     <p class="clearfix mb-0"><span class="float-md-start d-block d-md-inline-block mt-25">Copyright &copy;
             {{ date('Y') }} arya.org.uk<span class="d-none d-sm-inline-block">, All Rights Reserved Developed by thewebfutura</span></span></p>
 </footer>
 <button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
 <!-- END: Footer-->


 <!-- Modal -->
 <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <form id="confirmationForm" action="{{ route('admin.inactive') }}" method="POST">
                 @csrf
                 <div class="modal-body">
                     <textarea name="reason" id="reason" class="form-control h-auto" rows="5" placeholder="Enter reason....."
                         required></textarea>
                     <input type="hidden" name="user_id" id="userId">
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                     <button type="submit" class="btn btn-primary" id="confirmInactive">Submit</button>
                 </div>
             </form>
         </div>
     </div>
 </div>

 {{-- <script>
     $(document).ready(function() {
         console.log('Document ready');

         $('.modalopen').on('click', function(e) {
             e.preventDefault();
             var userId = $(this).data('userid');
             $('#userId').val(userId);
             $('#confirmationModal').modal('show');
         });
     });
 </script> --}}

 <script>
     @if (Session::has('message'))
         toastr.options = {
             "closeButton": true,
             "progressBar": true
         }
         toastr.success("{{ session('message') }}");
     @endif

     @if (Session::has('error'))
         toastr.options = {
             "closeButton": true,
             "progressBar": true
         }
         toastr.error("{{ session('error') }}");
     @endif

     @if (Session::has('info'))
         toastr.options = {
             "closeButton": true,
             "progressBar": true
         }
         toastr.info("{{ session('info') }}");
     @endif

     @if (Session::has('warning'))
         toastr.options = {
             "closeButton": true,
             "progressBar": true
         }
         toastr.warning("{{ session('warning') }}");
     @endif
 </script>
