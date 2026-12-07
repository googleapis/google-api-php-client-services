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

class GoogleCloudAiplatformV1DocumentMediaMetadata extends \Google\Collection
{
  protected $collection_key = 'contentLayers';
  /**
   * Optional. Content layers to return. If empty, defaults to [PAGE_IMAGE] when
   * DocumentMediaMetadata is set. When DocumentMediaMetadata is not set,
   * default document processing is used (for example, page images for PDFs).
   *
   * @var string[]
   */
  public $contentLayers;
  /**
   * Optional. 1-indexed inclusive end page.
   *
   * @var int
   */
  public $endPage;
  /**
   * Optional. 1-indexed inclusive start page.
   *
   * @var int
   */
  public $startPage;

  /**
   * Optional. Content layers to return. If empty, defaults to [PAGE_IMAGE] when
   * DocumentMediaMetadata is set. When DocumentMediaMetadata is not set,
   * default document processing is used (for example, page images for PDFs).
   *
   * @param string[] $contentLayers
   */
  public function setContentLayers($contentLayers)
  {
    $this->contentLayers = $contentLayers;
  }
  /**
   * @return string[]
   */
  public function getContentLayers()
  {
    return $this->contentLayers;
  }
  /**
   * Optional. 1-indexed inclusive end page.
   *
   * @param int $endPage
   */
  public function setEndPage($endPage)
  {
    $this->endPage = $endPage;
  }
  /**
   * @return int
   */
  public function getEndPage()
  {
    return $this->endPage;
  }
  /**
   * Optional. 1-indexed inclusive start page.
   *
   * @param int $startPage
   */
  public function setStartPage($startPage)
  {
    $this->startPage = $startPage;
  }
  /**
   * @return int
   */
  public function getStartPage()
  {
    return $this->startPage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1DocumentMediaMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DocumentMediaMetadata');
