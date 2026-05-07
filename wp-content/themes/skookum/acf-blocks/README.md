## Make a Gutenberg Block with ACF

### 1. Register a new block. Every block has multiple steps:
- Create a new folder within /acf-blocks/ with the block name.
- Within the new folder, create a new php file using the block name with dashes between words. This is the block's markup.
- Within the same folder, create another new php file using the block name with dashes between words and appending, '-reg' at the end. This is the block's registration. Copy the demo registration and replace the name, title, and filepath with your new block.
- Create a new scss file using the block's name with dashes between words and the block's name as the main class wrapper.
- Add new block to the functions.php within the 'skookum_allowed_block_types' function.
    
### 2. Create new field group in the CMS with whatever fields you like.
- Add the require to your new block filepath inside /acf-blocks/acf-blocks.php
- Make sure to go to the settings at the bottom of the group page > (Show this field group if) rules: Block (is equal to) your new block.
- Save the group, and then go to ACF > Tools > Export > Select your new field group and 'Genereate PHP'.
- Copy the PHP code snippet into your block-reg.php file you previously created.

### 3. Go to a new page on your local and test by making sure your new block is showing up in the block library as expected. 
- Use the block with various settings and entering in the fields and save your page.
- Ensure your block shows up as expected in the CMS.
