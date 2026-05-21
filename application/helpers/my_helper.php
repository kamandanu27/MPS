<?php
    function active_menu($uri_segment) {
        $CI =& get_instance();
        // Exact match or matches segments
        $uri_string = $CI->uri->uri_string();
        
        // If exact match
        if ($uri_string == $uri_segment) return 'active';
        
        // Split and check segments for treeview groups
        $segments = explode('/', $uri_string);
        $search_segments = explode('/', $uri_segment);
        
        // Check if all search segments are in the URI segments at correct positions
        $match = true;
        foreach ($search_segments as $index => $val) {
            if (!isset($segments[$index]) || $segments[$index] != $val) {
                $match = false;
                break;
            }
        }
        
        return $match ? 'active' : '';
    }

    function menu_open($uri_segment) {
        $CI =& get_instance();
        $uri_string = $CI->uri->uri_string();
        $segments = explode('/', $uri_string);
        
        // Check if the first segment matches the given segment
        return (isset($segments[0]) && $segments[0] == $uri_segment) ? 'menu-open' : '';
    }
    
?>