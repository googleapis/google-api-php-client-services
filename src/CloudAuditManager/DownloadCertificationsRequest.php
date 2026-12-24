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

namespace Google\Service\CloudAuditManager;

class DownloadCertificationsRequest extends \Google\Model
{
  /**
   * Required. The certification framework to download. Supported values: *
   * `fedramp-20x-class-b` * `fedramp-cr26-google-services-certification-data` *
   * `fedramp-cr26-workspace-certification-data` * `fedramp-cr26-emergency-test-
   * files` Values are case-insensitive. Unsupported values return an
   * `INVALID_ARGUMENT` error.
   *
   * @var string
   */
  public $certificationFramework;

  /**
   * Required. The certification framework to download. Supported values: *
   * `fedramp-20x-class-b` * `fedramp-cr26-google-services-certification-data` *
   * `fedramp-cr26-workspace-certification-data` * `fedramp-cr26-emergency-test-
   * files` Values are case-insensitive. Unsupported values return an
   * `INVALID_ARGUMENT` error.
   *
   * @param string $certificationFramework
   */
  public function setCertificationFramework($certificationFramework)
  {
    $this->certificationFramework = $certificationFramework;
  }
  /**
   * @return string
   */
  public function getCertificationFramework()
  {
    return $this->certificationFramework;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(DownloadCertificationsRequest::class, 'Google_Service_CloudAuditManager_DownloadCertificationsRequest');
