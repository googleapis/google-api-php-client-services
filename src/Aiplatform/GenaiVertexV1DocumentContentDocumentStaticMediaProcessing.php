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

class GenaiVertexV1DocumentContentDocumentStaticMediaProcessing extends \Google\Model
{
  protected $pageOptionsType = GenaiVertexV1DocumentContentPageProcessingOptions::class;
  protected $pageOptionsDataType = '';
  protected $spreadsheetOptionsType = GenaiVertexV1DocumentContentSpreadsheetProcessingOptions::class;
  protected $spreadsheetOptionsDataType = '';

  /**
   * Options for paginated documents. Only valid for paginated document MIME
   * types (e.g. PDF, Office documents, and presentations).
   *
   * @param GenaiVertexV1DocumentContentPageProcessingOptions $pageOptions
   */
  public function setPageOptions(GenaiVertexV1DocumentContentPageProcessingOptions $pageOptions)
  {
    $this->pageOptions = $pageOptions;
  }
  /**
   * @return GenaiVertexV1DocumentContentPageProcessingOptions
   */
  public function getPageOptions()
  {
    return $this->pageOptions;
  }
  /**
   * Options for spreadsheets. Only valid for spreadsheet MIME types (.xlsx,
   * .xls, .ods).
   *
   * @param GenaiVertexV1DocumentContentSpreadsheetProcessingOptions $spreadsheetOptions
   */
  public function setSpreadsheetOptions(GenaiVertexV1DocumentContentSpreadsheetProcessingOptions $spreadsheetOptions)
  {
    $this->spreadsheetOptions = $spreadsheetOptions;
  }
  /**
   * @return GenaiVertexV1DocumentContentSpreadsheetProcessingOptions
   */
  public function getSpreadsheetOptions()
  {
    return $this->spreadsheetOptions;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1DocumentContentDocumentStaticMediaProcessing::class, 'Google_Service_Aiplatform_GenaiVertexV1DocumentContentDocumentStaticMediaProcessing');
