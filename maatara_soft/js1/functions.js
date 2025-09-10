// JavaScript Document
$(document).ready(function(e) {
	var rpadd=$("#rpadd").val();
	if(rpadd==1 || rpadd=='')
	{
    	$("#padd").hide();
	}
	var st3fld=$("#field").val();
	
	if($("#addexm").val()==1)
	{
		$(".exams").show();
	}else{
		$(".exams").hide();
	}
	
});
function sel_state(id)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#state").html(state);
		}
	})
}
function sel_state1(id)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#state1").html(state);
		}
	})
}
function paddres(cndtn)
{
	if(cndtn=='0'){
		$("#padd").show();	
	}else{
		$("#padd").hide();
	}
}

function adexm1(cndn){
	if(cndn==1)
	{
		$(".exams").show();
		$(".exmoption").show();
	}else if(cndn==0){
		$(".exams").hide();
		removeexm("ielts");
		removeexm("toefl");
		removeexm("toefl_pbt");
		removeexm("pte");
		removeexm("gre");
		removeexm("gmat");
		removeexm("sat");
		removeexm("others");
	}
}

function pgstates(id,pos)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			$("#pgstatef"+pos).html(state);
		}
	})
}
function ugstates(id,pos)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#stateug"+pos).html(state);
		}
	})
}
function get_state(id,pos){
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			$("#"+pos).html(state);
		}
	})
}
function expstates(id,pos)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#expstate"+pos).html(state);
		}
	})
}

function dcstates(id)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#statedc").html(state);
		}
	})
}
function hsstates(id)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#statehs").html(state);
		}
	})
}
function scstate(id)
{
	var content="task=chgstate&id="+id;
	$.ajax({
		type:"GET",
		url:"ajax/ajax.php",
		data:content,
		success:function(state){
			//alert(state);
			$("#statesc").html(state);
		}
	})
}

function employee_info(id){
	if(id==1)
	{
		$("#expirence_panel").show();
		$(".exp_default").attr('required','required');
	}else if(id==0){
		$("#expirence_panel").hide();
		for(i=1; i<=10; i++)
		{
			if(i==1)
			{
				
			}else{
				$(".exppanel"+i).remove();
			}
		}
	}
	
}