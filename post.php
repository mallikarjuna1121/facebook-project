<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div id="add_post">
        <textarea name="newPost" id="new_post"></textarea>
        <button onclick="addPost()">Add Post</button>
    </div>


    <script>
        function addPost(){
        let post=document.getElementById("postForm");
        if(post==""){
            alert("enter something");
        }
        let x=new XMLHttpRequest();
        x.onreadystatechange=function(){
            if(x.readyState==4 && x.status==400){
                alert("post added"+this.responseText);
            }
        }
        x.open("GET","add.php?content="+post,true);
        x.send();
    }
    </script>
</body>
</html>