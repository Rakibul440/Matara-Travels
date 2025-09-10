<div style="float:right; margin-top:15px; height:30px; font-size:13px;">
			               	Page:<?php echo $page."/".$pages; ?>
			                  <?php
									        $parts = parse_url($url);
									        $queryParams = array();
									        unset($queryParams['page']);
									        $queryString = http_build_query($queryParams);
									        $url = "".$queryString."&".$_SERVER['QUERY_STRING'];
									        if(isset($_GET['page'])){
									            $url = str_replace("page=".$_GET['page'], "", $url);
									        }
									        $url = str_replace("&&","&",$url);
									        if($pages>=1 && $page<=$pages)
									        {
									            if($page>=2)
									            {
									                echo '<a class="paging" href="'.$dynamic_page.'?page=1'.$url.'">First Page '.'</a>';
									            }
									            if($page<=3)
									            {
									                for($x=1; $x<=$page+2; $x++)
									                {
									                    if($x<=$pages)
									                    {
									                        echo ($x==$page) ? '<strong> <a class="paging pageactive" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a></strong>' : '<a class="paging" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a>';
									                    }
									                }
									            }else{
									                for($x=$page-2; $x<=$page+2; $x++)
									                {
									                    if($x<=$pages)
									                    {
									                        echo ($x==$page) ? '<strong> <a class="paging pageactive" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a></strong>' : '<a class="paging" href="'.$dynamic_page.'?page='.$x.''.$url.'">'.$x.' '.'</a>';
									                    }
									                }
									            }
									            $lastcount=$pages-$page;
									            if($lastcount>2)
									            {
									                echo '<a class="paging" href="'.$dynamic_page.'?page='.$pages.''.$url.'">Last Page '.'</a>';
									            }
									        }
									        ?>
			               </div>