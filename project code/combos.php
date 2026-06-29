<!DOCTYPE HTML >

<html>
<head>
<title>Region > Country > Division</title>
<script type="text/javascript" >

// Countries
//var country_arr = new Array("India","USA","UK");

// States
var state_array = new Array();
state_array[0]="";
state_array[1] = "Gujarat|Rajasthan|Maharashtra";
state_array[2] = "CA|LA";
state_array[3] = "London";

function fill_states()
{
    //country.selectedIndex -> selected option's index 
    var states=state_array[country.selectedIndex].split("|")
    
    state.length=0;
    state.options[0]=new Option("Select State","");
    state.selectedIndex=0;
    for (i=0;i<states.length;i++)
    {
        state.options[i+1]=new Option(states[i],states[i])
    }

}
</script>
</head>
<body>
    <div align="center">
         <h1>  Country/State Selection </h1>
        <br/>Select Country :
        <select id="country" name="country" onchange="fill_states()">
            <option value="">-Select Country--</option>
            <option value="India">India</option>
            <option value="USA">USA</option>
            <option value="UK">UK</option>
        </select>
        <br /><br/><br/>
        State:  <select name="state" id="state"></select>
        <br/> <br/><br/>               
    </div>
</body></html>
