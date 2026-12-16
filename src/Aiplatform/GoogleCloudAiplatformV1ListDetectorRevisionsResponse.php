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

class GoogleCloudAiplatformV1ListDetectorRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'detectors';
  protected $detectorsType = GoogleCloudAiplatformV1Detector::class;
  protected $detectorsDataType = 'array';
  /**
   * A token to retrieve the next page of results.
   *
   * @var string
   */
  public $nextPageToken;

  /**
   * The detector as configured at each revision, newest first.
   *
   * @param GoogleCloudAiplatformV1Detector[] $detectors
   */
  public function setDetectors($detectors)
  {
    $this->detectors = $detectors;
  }
  /**
   * @return GoogleCloudAiplatformV1Detector[]
   */
  public function getDetectors()
  {
    return $this->detectors;
  }
  /**
   * A token to retrieve the next page of results.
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
class_alias(GoogleCloudAiplatformV1ListDetectorRevisionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDetectorRevisionsResponse');
