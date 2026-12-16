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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListOnlineEvaluatorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  /**
   * A token to retrieve the next page. Absence of this field indicates there
   * are no subsequent pages.
   *
   * @var string
   */
  public $nextPageToken;
  protected $onlineEvaluatorsType = GoogleCloudAiplatformV1OnlineEvaluator::class;
  protected $onlineEvaluatorsDataType = 'array';
  /**
   * Unordered list. OnlineEvaluators that could not be reached, for example
   * when the customer-managed encryption key (CMEK) securing the
   * OnlineEvaluator is disabled or destroyed. Format:
   * projects/{project}/locations/{location}/onlineEvaluators/{id}.
   *
   * @var string[]
   */
  public $unreachable;

  /**
   * A token to retrieve the next page. Absence of this field indicates there
   * are no subsequent pages.
   *
   * @param string $nextPageToken
   */
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  /**
   * @return string
   */
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  /**
   * A list of OnlineEvaluators matching the request.
   *
   * @param GoogleCloudAiplatformV1OnlineEvaluator[] $onlineEvaluators
   */
  public function setOnlineEvaluators($onlineEvaluators)
  {
    $this->onlineEvaluators = $onlineEvaluators;
  }
  /**
   * @return GoogleCloudAiplatformV1OnlineEvaluator[]
   */
  public function getOnlineEvaluators()
  {
    return $this->onlineEvaluators;
  }
  /**
   * Unordered list. OnlineEvaluators that could not be reached, for example
   * when the customer-managed encryption key (CMEK) securing the
   * OnlineEvaluator is disabled or destroyed. Format:
   * projects/{project}/locations/{location}/onlineEvaluators/{id}.
   *
   * @param string[] $unreachable
   */
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  /**
   * @return string[]
   */
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1ListOnlineEvaluatorsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListOnlineEvaluatorsResponse');
