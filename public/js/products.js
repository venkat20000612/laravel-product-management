$("#productForm").submit(function(e) {

    e.preventDefault();

    $.ajax({

        url: "/product",
        type: "POST",
        data: $(this).serialize(),

        success: function(response){

            $("#successMessage")
            .removeClass("d-none")
            .text(response.message);

            $("#productForm")[0].reset();

            $('input[name="id"]').remove();

            $("button[type='submit']")
                    .removeClass("btn-success")
                    .addClass("btn-primary")
                    .text("Submit");


            let rows = "";
            let grandTotal = 0;

            response.products.forEach(function(product, index){
                grandTotal += product.quantity * product.price;

                rows += `
                
                <tr>
                    <td>${index + 1}</td>
                    <td>${product.product_name}</td>
                    <td>${product.quantity}</td>
                    <td>${product.price}</td>
                    <td>${product.datetime}</td>
                    <td>${product.quantity * product.price}</td>

                    <td>
                        <button type="button" class="btn btn-warning btn-sm editBtn" data-id="${product.id}">
                            Edit
                        </button>

                        <button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="${product.id}">
                            Delete
                        </button>
                    </td>
                </tr>

                `
            })



            rows += `
            
            <tr>
                <td colspan="5" class="text-end">
                    <strong>Grand Total</strong>
                </td>
                <td>
                    <strong>${grandTotal}</strong>
                </td>
                <td></td>
            </tr>
            
            `

            $("tbody").html(rows);
        },

        error: function(){
            alert("smoething Went wrong")
        }

    });

});



$(document).on("click", ".editBtn", function(){

    let id = $(this).data("id");

    $.ajax({

        url: "/product/edit/" + id,
        type: "GET",

        success: function(response){
            $("#product_name").val(response.product.product_name);

            $("#quantity").val(response.product.quantity);

            $("#price").val(response.product.price);

            if ($("input[name='id']").length) {

                $("input[name='id']").val(response.product.id);
            } else {

            $("#productForm").append(
                '<input type="hidden" name="id" value="' + response.product.id + '">'
                );
            }


            if ($("input[name='datetime']").length) {

                $("input[name='datetime']").val(response.product.datetime);
            } else {
                $("#productForm").append(
                    '<input type="hidden" name="datetime" value="' + response.product.datetime + '">'
                );
            }

            

            $("button[type='submit']")
                .removeClass("btn-primary")
                .addClass("btn-success")
                .text("Update");

        },

        error: function() {
                console.log("Product not found");
            }

    })

});



$(document).on("click", ".deleteBtn", function(){

    let id = $(this).data("id");

    $.ajax({

        url: "/product/delete/" + id,
        type: "DELETE",

        data: {
            _token: $('input[name="_token"]').val()
        },


        success: function(response){

            $("#successMessage")
                .removeClass("d-none")
                .text(response.message);


            let rows = "";

            let grandTotal = 0;

            response.products.forEach(function(product, index){

                grandTotal += product.quantity * product.price;

                rows +=`
                
                <tr>
                    <td>${index + 1}</td>
                    <td>${product.product_name}</td>
                    <td>${product.quantity}</td>
                    <td>${product.price}</td>
                    <td>${product.datetime}</td>
                    <td>${product.quantity * product.price}</td>
                    <td>
                        <button type="button" class="btn btn-warning btn-sm editBtn" data-id="${product.id}">
                            Edit
                        </button>

                        <button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="${product.id}">
                            Delete
                        </button>
                    </td>
                </tr>

              `
            })

            rows += `
            <tr>
                <td colspan="5" class="text-end"><strong>Grand Total</strong></td>
                <td><strong>${grandTotal}</strong></td>
                <td></td>
            </tr>
            `

            $("tbody").html(rows);

        },

        error: function(){
            alert("something went worng")
        }

    })

})