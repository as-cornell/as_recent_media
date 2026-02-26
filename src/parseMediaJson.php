<?php

namespace Drupal\as_recent_media;

/**
 * extend Drupal's Twig_Extension class
 */
class parseMediaJson extends \Twig\Extension\AbstractExtension
{

  /**
   * {@inheritdoc}
   * Let Drupal know the name of custom extension
   */
  public function getName()
  {
    return 'as_recent_media.parse.json';
  }


  /**
   * {@inheritdoc}
   * Return custom twig function to Drupal
   */
  public function getFunctions()
  {
    return [
      new \Twig\TwigFunction('parse_media_json', [$this, 'parse_media_json']),
    ];
  }

  /**
   * Parses media JSON data into array for theming
   *
   * @param string $netid
   *   person netid passed from field in twig template
   *
   * @return array $person_record
   *   data in array for theming
   */
  public function parse_media_json($items_shown)
  {

    $recent_media = [];
    // make items shown a real number
    if (!empty($items_shown)) {
      $items_shown = intval($items_shown) -1;
    }


    $items_count = 0;
    $recent_media_json = as_recent_media_get_json();
    //dump ($recent_media_json);
    if (!empty($recent_media_json)) {
      foreach($recent_media_json as $media_data) {
        //dump($media_data);
        if ($items_count <= $items_shown) {
          $recent_media[] = array(
            'title' => $media_data['title'], 
            'source' => $media_data['media_source'], 
            'link' => $media_data['field_news_link'], 
            'date' => $media_data['field_news_date'], 
            'people' => $media_data['related_people'], 
            'departments' => $media_data['field_related_department']
          );
          $items_count++;
        }
      }

    }
    //dump($recent_media);
    return $recent_media;

  }
}
