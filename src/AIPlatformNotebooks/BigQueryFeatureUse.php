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

namespace Google\Service\AIPlatformNotebooks;

class BigQueryFeatureUse extends \Google\Model
{
  /**
   * Not used.
   */
  public const FEATURE_FEATURE_UNSPECIFIED = 'FEATURE_UNSPECIFIED';
  /**
   * Format SQL in the query editor.
   */
  public const FEATURE_FORMAT_SQL = 'FORMAT_SQL';
  /**
   * Copy code that runs the editor's query into a DataFrame.
   */
  public const FEATURE_COPY_DATAFRAME_CODE = 'COPY_DATAFRAME_CODE';
  /**
   * Copy a table's ID.
   */
  public const FEATURE_COPY_TABLE_ID = 'COPY_TABLE_ID';
  /**
   * Copy a SELECT statement for a table.
   */
  public const FEATURE_COPY_SELECT_STATEMENT = 'COPY_SELECT_STATEMENT';
  /**
   * Search tables and datasets.
   */
  public const FEATURE_SEARCH = 'SEARCH';
  /**
   * Load a table's preview rows.
   */
  public const FEATURE_TABLE_PREVIEW = 'TABLE_PREVIEW';
  /**
   * Open a dataset's or table's details.
   */
  public const FEATURE_OPEN_DETAILS = 'OPEN_DETAILS';
  /**
   * Open the query history panel.
   */
  public const FEATURE_OPEN_HISTORY = 'OPEN_HISTORY';
  /**
   * Generate statistics for a table's columns.
   */
  public const FEATURE_GENERATE_STATS = 'GENERATE_STATS';
  /**
   * Any other feature.
   */
  public const FEATURE_OTHER_FEATURE = 'OTHER_FEATURE';
  /**
   * Required. The feature that was used.
   *
   * @var string
   */
  public $feature;

  /**
   * Required. The feature that was used.
   *
   * Accepted values: FEATURE_UNSPECIFIED, FORMAT_SQL, COPY_DATAFRAME_CODE,
   * COPY_TABLE_ID, COPY_SELECT_STATEMENT, SEARCH, TABLE_PREVIEW, OPEN_DETAILS,
   * OPEN_HISTORY, GENERATE_STATS, OTHER_FEATURE
   *
   * @param self::FEATURE_* $feature
   */
  public function setFeature($feature)
  {
    $this->feature = $feature;
  }
  /**
   * @return self::FEATURE_*
   */
  public function getFeature()
  {
    return $this->feature;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(BigQueryFeatureUse::class, 'Google_Service_AIPlatformNotebooks_BigQueryFeatureUse');
