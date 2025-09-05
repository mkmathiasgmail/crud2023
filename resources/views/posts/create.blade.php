
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
</head>
<body>
   <div class="container h-100 mt-5">
       <div class="row h-100 justify-content-center align-items-center">
           <div class="col-10 col-md-8 col-lg-6">
               <div class="card">
                   <div class="card-body">
                       <h3 class="card-title">Creer un poste</h3>
                       <form action="{{ route('posts.store') }}" method="post">
                           @csrf
                           <div class="form-group">
                               <label for="title">Titre</label>
                               <input type="text" class="form-control" id="title" name="title" required min="5" max="20">
                           </div>
                           <div class="form-group">
                               <label for="body">Contenu</label>
                               <textarea class="form-control" id="body" name="body" rows="3" required minlength="5" maxlength="500"></textarea>
                           </div>
                           <button type="submit" class="btn btn-primary mt-3">Creation</button>
                       </form>
                   </div>
               </div>
           </div>
       </div>
   </div>



</body>
</html>
