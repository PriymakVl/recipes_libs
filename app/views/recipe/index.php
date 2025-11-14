{% extends 'layouts/admin.php' %}

{% block content %}
 
<!-- Main Content -->
<div id="content">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

        <!-- Sidebar Toggle (Topbar) -->
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
        </button>
    </nav>
    <!-- End of Topbar -->

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800">Recipes</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">

        <a href="#" class="btn btn-success btn-icon-split">
            <span class="text">Add Recipe</span>
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Prep Time</th>
                        <th>Cook Time</th>
                        <th>Serving</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {% for recipe in recipes %}
                        <tr>
                            <td>{{ recipe.name }}</td>
                            <td>
                                <img 
                                    src="/assets/img/recipes/{{ recipe.img }}" 
                                    alt="{{ recipe.name }}"
                                    height="70px">
                                </td>
                            <td>{{ recipe.prep_time }}</td>
                            <td>{{ recipe.cook_time }}</td>
                            <td>{{ recipe.serving }}</td>
                            <td>
                                <a href="#" class="btn btn-primary btn-sm">
                                    <span class="text">Edit</span>
                                </a>
                                <a href="#" class="btn btn-danger btn-sm">
                                    <span class="text">Delete</span>
                                </a>
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

{% endblock %}