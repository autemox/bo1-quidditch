<!-- FOR INSERTING DISCUSSION TEXT -->

<script language="Javascript" type="text/javascript">
function insemot(emot) {

		if (document.shoutit.content.createTextRange && document.shoutit.content.caretPos) {

			var caretPos = document.shoutit.content.caretPos;

			caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ? emot + ' ' : emot;

			document.shoutit.content.focus();

		} else {

			document.shoutit.content.value+=emot;

			document.shoutit.content.focus();

		}

}
</script>


<style type="text/css">
.foo:hover {
    cursor: hand;
}
</style>

<script language="Javascript" type="text/javascript">

startList = function() {
if (document.all&&document.getElementById) {
navRoot = document.getElementById("nav");
for (i=0; i<navRoot.childNodes.length; i++) {
node = navRoot.childNodes[i];
if (node.nodeName=="LI") {
node.onmouseover=function() {
this.className+=" over";
  }
  node.onmouseout=function() {
  this.className=this.className.replace(" over", "");
   }
   }
  }
 }
}
window.onload=startList;

</script>