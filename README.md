PHP 8.3 Node.js 22.13+

Steps to start the project:

Clone the project to yourself  

Copy .env.example .env  

Create file 'database.sqlite' in the database folder  

Open a terminal in the project's root directory

Enter the commands in the terminal:

1. composer install
2. php artisan key:generate
3. php artisan migrate
4. npm install
5. npm run build
6. php artisan serve

The landing will be available at http://127.0.0.1:8000

Results of the project:  
  
 What has been done:  
 - responsive landing page - AppLab for screens up to 1600px using Laravel with blade components, HTML, Tailwind and Alpine JS;  
 - responsive for 1440/1024/768/375;  
 - working slider in section with comments;
 - working accordion in FAQ section; 
 - components for feature cards, plans, comments, items of FAQ;  
 - burger menu for screens under 768px;  
 - building page via Vite;  
 - hover&focus-visible on cards of plans, buttons, links;  
 - smooth scrolling to page sections on link click;  
 - semantic markup;
 - pictures with alt;
 - icons links, buttons without text, content icons with aria labels
 - pictures and icons are in SVG format except for those that could be to export only as raster images:    
 <b>&emsp;&emsp;&emsp;&emsp;&emsp;1. picture of figure's part for background and picture of phone in hero section;    
 &emsp;&emsp;&emsp;&emsp;&emsp;2. picture of phone in features section;  
 &emsp;&emsp;&emsp;&emsp;&emsp;3. all pictures in ultimate features section;  
 &emsp;&emsp;&emsp;&emsp;&emsp;4. all pictures in testimonial section;  
 &emsp;&emsp;&emsp;&emsp;&emsp;5. 2 pictures of stores in download section;  
 </b>  
    
What hasn't been done: -  
