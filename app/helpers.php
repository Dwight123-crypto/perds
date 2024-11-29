<?php 

use Carbon\Carbon;


if(!function_exists('formatDate'))
{
    /**
     * format date
     */
    function formatDate($date, $opt="fulldate")
    {
       return match($opt) {
           'dateInput' => date('Y-m-d', strtotime($date)),
           'fulldate' => date('F d,Y', strtotime($date)),
           'dateTime' => date('M d,Y h:iA', strtotime($date)),
           'dateTimeWithSeconds' => date('Y-m-d h:i:s', strtotime($date)),
           'dateTimeLocal' => date('Y-m-d\TH:i', strtotime($date)),
           'time' => date('h:iA', strtotime($date)),
       };
    }

}



if(!function_exists('handleNullAvatar'))
{
    /**
     * handle Null Avatar Image
     */
    function handleNullAvatar($img)
    {
        return $img ?? '/img/noimg.svg';
    }
}


if(!function_exists('handleNullImage'))
{
    /**
     * handle Null Image
     */
    function handleNullImage($img)
    {
        return $img ?? '/img/image_not_found.svg';
    }
}

if(!function_exists('handleNullFeaturedPhoto'))
{
    /**
     * handle Null Featured Photo
     */
    function handleNullFeaturedPhoto($img)
    {
        return $img ?? '/img/booking/calendar.svg';
    }
}


if(!function_exists('isLikedByAuthUser'))
{
     /**
     * check if this model is liked by authenticated user
     */
    function isLikedByAuthUser($auth_user, $likers) 
    {
        $post_likers = [];// users who likes the post

        foreach($likers as $liker) {
        $post_likers[] = $liker->user_id; // get user id 
        }

        return  (in_array($auth_user, $post_likers)) ? true : false; // check if the user has already liked the post
    }
}

if(!function_exists('isOnline'))
{
    function isOnline($bool)
    {
        return $bool == 1 ? "<span class='badge badge-success'>Online</span>" : "<span class='badge badge-primary'>Walk-In</span>";
    }
}

if (!function_exists('isAvailable')) {
    function isAvailable($bool)
    {
        return $bool == 1 ? "<span class='badge badge-success'>Available <i class='fas fa-check-circle ml-1'></i></span>" : "<span class='badge badge-danger'>Out of Stock <i class='fas fa-times-circle ml-1'></i></span>";
    }
}


if(!function_exists('getAge'))
{
    /**
     * calculate the age base on the given date
     */
    function getAge($birth_date)
    {
        if($birth_date) {
            return \Carbon\Carbon::parse($birth_date)->age;
        }
    }

}


if(!function_exists('handleBookingStatus'))
{
     /**
     * check if the status is pending | approved | canceled
     */
    function handleBookingStatus($status)
    {
        return match($status) {
            0 => "<span class='badge badge-primary'>Pending <i class='fas fa-spinner ml-1'></i></span>",
            1 => "<span class='badge badge-success'>Approved <i class='fas fa-check-circle ml-1'></i></span>",
            2 => "<span class='badge badge-danger'>Canceled <i class='fas fa-times-circle ml-1'></i></span>",
        };
    }

}


if(!function_exists('handlePostStatus'))
{
     /**
     * handle post status
     */
    function handlePostStatus($post)
    {
        $category = $post->category->name ;

        return match($post->status) {
                0 => "<span class='badge bg-optional p-2 text-white'>
                        <i class='fas fa-paw mr-1'></i> $category 
                    </span>",
                1 => "<span class='badge bg-danger p-2 text-white'>
                        <i class='fas fa-exclamation-triangle mr-1'></i> $category
                    </span>",
                2 => "<span class='badge bg-gray p-2 text-white' style='text-decoration: line-through'>
                        <i class='fas fa-exclamation-triangle mr-1'></i> $category
                    </span>
                    <span class='badge bg-success p-2 text-white'>
                    SOLVED
                        <i class='fas fa-check-circle ml-1'></i>  
                    </span>
                    ",
        };
    }

}


if(!function_exists('truncateText'))
{
    /**
     * truncate text
     */
    function truncateText($string, $length = 150)
    {
       return \Illuminate\Support\Str::limit($string, $length, $end='...');
    }

}


if (!function_exists('handleDateType')) {
    /**
     * Determine the date type as T/TH or MWF.
     *
     * @param string $given_date
     * @return string
     */
    function handleDateType($given_date)
    {
        $date = Carbon::parse($given_date);
        
        // Determine if it is T/TH
        if ($date->isTuesday() || $date->isThursday()) {
            return "<span class='badge badge-success'>T/TH</span>";
        } 
        
        // Determine if it is MWF
        if ($date->isMonday() || $date->isWednesday() || $date->isFriday()) {
            return "<span class='badge badge-success'>M/W/F</span>";
        } 

        // Default case
        return "<span class='badge badge-warning'>Other</span>";
    }
}

if(!function_exists('isPaymentMethodOnline'))
{
     /**
     * check if the payment status is online || offline
     */
    
    function isPaymentMethodOnline($bool)
    {
        return $bool ? "<span class='badge badge-success'>Online</span>" : "<span class='badge badge-danger'>Offline</span>";
    }
}


function sayHello()
{
    return "hello";
}