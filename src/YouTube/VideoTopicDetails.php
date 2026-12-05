<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\YouTube;

class VideoTopicDetails extends \Google\Collection
{
  protected $collection_key = 'topicIds';
  /**
   * Deprecated: Announced November 10, 2016, and supported until November 10,
   * 2017. The API no longer returns values for this property; use
   * `topicDetails.topicCategories` instead.
   *
   * @deprecated
   * @var string[]
   */
  public $relevantTopicIds;
  /**
   * A list of Wikipedia URLs that provide a high-level description of the
   * video's content.
   *
   * @var string[]
   */
  public $topicCategories;
  /**
   * Deprecated: Announced November 10, 2016; the API stopped returning values
   * for this property after February 10, 2017. Use
   * `topicDetails.topicCategories` instead.
   *
   * @deprecated
   * @var string[]
   */
  public $topicIds;

  /**
   * Deprecated: Announced November 10, 2016, and supported until November 10,
   * 2017. The API no longer returns values for this property; use
   * `topicDetails.topicCategories` instead.
   *
   * @deprecated
   * @param string[] $relevantTopicIds
   */
  public function setRelevantTopicIds($relevantTopicIds)
  {
    $this->relevantTopicIds = $relevantTopicIds;
  }
  /**
   * @deprecated
   * @return string[]
   */
  public function getRelevantTopicIds()
  {
    return $this->relevantTopicIds;
  }
  /**
   * A list of Wikipedia URLs that provide a high-level description of the
   * video's content.
   *
   * @param string[] $topicCategories
   */
  public function setTopicCategories($topicCategories)
  {
    $this->topicCategories = $topicCategories;
  }
  /**
   * @return string[]
   */
  public function getTopicCategories()
  {
    return $this->topicCategories;
  }
  /**
   * Deprecated: Announced November 10, 2016; the API stopped returning values
   * for this property after February 10, 2017. Use
   * `topicDetails.topicCategories` instead.
   *
   * @deprecated
   * @param string[] $topicIds
   */
  public function setTopicIds($topicIds)
  {
    $this->topicIds = $topicIds;
  }
  /**
   * @deprecated
   * @return string[]
   */
  public function getTopicIds()
  {
    return $this->topicIds;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoTopicDetails::class, 'Google_Service_YouTube_VideoTopicDetails');
