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

class ReportInstanceTelemetryResponse extends \Google\Model
{
  /**
   * How long the instance should wait before its next report.
   *
   * @var string
   */
  public $nextReportDelay;

  /**
   * How long the instance should wait before its next report.
   *
   * @param string $nextReportDelay
   */
  public function setNextReportDelay($nextReportDelay)
  {
    $this->nextReportDelay = $nextReportDelay;
  }
  /**
   * @return string
   */
  public function getNextReportDelay()
  {
    return $this->nextReportDelay;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReportInstanceTelemetryResponse::class, 'Google_Service_AIPlatformNotebooks_ReportInstanceTelemetryResponse');
