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

namespace Google\Service\OracleDatabase;

class RefreshAutonomousDatabaseRequest extends \Google\Model
{
  /**
   * Required. The timestamp to which the Autonomous Database refreshable clone
   * will be refreshed. Changes made in the primary database after this
   * timestamp are not part of the data refresh. The timestamp must be at least
   * 1 minute in the past, at most 7 days in the past, and later than the
   * previous refresh point. If more than 7 days pass without a refresh, the
   * clone automatically disconnects from its source database and you must re-
   * clone the database.
   *
   * @var string
   */
  public $refreshCutoffTime;

  /**
   * Required. The timestamp to which the Autonomous Database refreshable clone
   * will be refreshed. Changes made in the primary database after this
   * timestamp are not part of the data refresh. The timestamp must be at least
   * 1 minute in the past, at most 7 days in the past, and later than the
   * previous refresh point. If more than 7 days pass without a refresh, the
   * clone automatically disconnects from its source database and you must re-
   * clone the database.
   *
   * @param string $refreshCutoffTime
   */
  public function setRefreshCutoffTime($refreshCutoffTime)
  {
    $this->refreshCutoffTime = $refreshCutoffTime;
  }
  /**
   * @return string
   */
  public function getRefreshCutoffTime()
  {
    return $this->refreshCutoffTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(RefreshAutonomousDatabaseRequest::class, 'Google_Service_OracleDatabase_RefreshAutonomousDatabaseRequest');
