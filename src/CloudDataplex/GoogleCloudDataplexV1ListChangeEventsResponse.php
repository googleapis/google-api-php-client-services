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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListChangeEventsResponse extends \Google\Collection
{
  protected $collection_key = 'changeEvents';
  protected $changeEventsType = GoogleCloudDataplexV1ChangeEvent::class;
  protected $changeEventsDataType = 'array';
  /**
   * A token, which can be sent as page_token to retrieve the next page. If this
   * field is omitted, there are no subsequent pages.
   *
   * @var string
   */
  public $nextPageToken;

  /**
   * The list of ChangeEvents.
   *
   * @param GoogleCloudDataplexV1ChangeEvent[] $changeEvents
   */
  public function setChangeEvents($changeEvents)
  {
    $this->changeEvents = $changeEvents;
  }
  /**
   * @return GoogleCloudDataplexV1ChangeEvent[]
   */
  public function getChangeEvents()
  {
    return $this->changeEvents;
  }
  /**
   * A token, which can be sent as page_token to retrieve the next page. If this
   * field is omitted, there are no subsequent pages.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1ListChangeEventsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListChangeEventsResponse');
