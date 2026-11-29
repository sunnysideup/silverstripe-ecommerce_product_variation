<div class="productImage">
<% if Image %>
	<%-- TODO: check translation syntax for Silverstripe 6 --%>
	<a href="$Image.LargeImage.Link" class="colorboxImagePopup"><img src="$Image.SmallImage.URL" alt="<% sprintf(_t("Product.IMAGE","%s image"),$Title.ATT) %>" width="$Image.SmallImage.Width" height="$Image.SmallImage.Height" /></a>
<% end_if %>
</div>


