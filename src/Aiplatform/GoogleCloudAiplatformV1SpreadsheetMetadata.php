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

class GoogleCloudAiplatformV1SpreadsheetMetadata extends \Google\Collection
{
  protected $collection_key = 'contentLayers';
  /**
   * Optional. Content layers to return. If empty, defaults to [DATA, FORMULAS]
   * when SpreadsheetMetadata is set.
   *
   * @var string[]
   */
  public $contentLayers;
  /**
   * Optional. The 1-indexed index of the sheet to extract, in workbook order.
   * If not set, all sheets are extracted.
   *
   * @var int
   */
  public $sheetIndex;
  /**
   * Optional. The range of cells to extract, in A1 notation (e.g. "A1:D10"). If
   * not set, the full occupied area of the sheet is used.
   *
   * @var string
   */
  public $visibleCells;

  /**
   * Optional. Content layers to return. If empty, defaults to [DATA, FORMULAS]
   * when SpreadsheetMetadata is set.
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
   * Optional. The 1-indexed index of the sheet to extract, in workbook order.
   * If not set, all sheets are extracted.
   *
   * @param int $sheetIndex
   */
  public function setSheetIndex($sheetIndex)
  {
    $this->sheetIndex = $sheetIndex;
  }
  /**
   * @return int
   */
  public function getSheetIndex()
  {
    return $this->sheetIndex;
  }
  /**
   * Optional. The range of cells to extract, in A1 notation (e.g. "A1:D10"). If
   * not set, the full occupied area of the sheet is used.
   *
   * @param string $visibleCells
   */
  public function setVisibleCells($visibleCells)
  {
    $this->visibleCells = $visibleCells;
  }
  /**
   * @return string
   */
  public function getVisibleCells()
  {
    return $this->visibleCells;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1SpreadsheetMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpreadsheetMetadata');
