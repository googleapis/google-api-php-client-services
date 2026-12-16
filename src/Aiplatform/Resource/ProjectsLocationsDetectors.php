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

namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1Detector;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1DisableDetectorRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1EnableDetectorRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListDetectorRevisionsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListDetectorsResponse;
use Google\Service\Aiplatform\GoogleProtobufEmpty;

/**
 * The "detectors" collection of methods.
 * Typical usage is:
 *  <code>
 *   $aiplatformService = new Google\Service\Aiplatform(...);
 *   $detectors = $aiplatformService->projects_locations_detectors;
 *  </code>
 */
class ProjectsLocationsDetectors extends \Google\Service\Resource
{
  /**
   * Creates a new customer-defined Detector. The detector is always created
   * DISABLED; EnableDetector starts it scanning. (detectors.create)
   *
   * @param string $parent Required. The resource name of the Location to create
   * the Detector in. Format: `projects/{project}/locations/{location}`
   * @param GoogleCloudAiplatformV1Detector $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string detectorId Optional. The ID to use for the Detector, which
   * becomes the final component of its resource name. Must match
   * `^[a-z]([a-z0-9-]{0,61}[a-z0-9])?$`. If omitted, the server generates one.
   * @return GoogleCloudAiplatformV1Detector
   * @throws \Google\Service\Exception
   */
  public function create($parent, GoogleCloudAiplatformV1Detector $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1Detector::class);
  }
  /**
   * Deletes a specific detector. Hard and irreversible: the detector is gone from
   * every read path at once. (detectors.delete)
   *
   * @param string $name Required. The name of the detector to delete. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param array $optParams Optional parameters.
   * @return GoogleProtobufEmpty
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  /**
   * Disables a specific detector, so that it stops scanning. Disabling an
   * already-DISABLED detector succeeds and changes nothing. The detector's config
   * and history survive; only DeleteDetector removes a detector.
   * (detectors.disable)
   *
   * @param string $name Required. The name of the detector to disable. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param GoogleCloudAiplatformV1DisableDetectorRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GoogleCloudAiplatformV1Detector
   * @throws \Google\Service\Exception
   */
  public function disable($name, GoogleCloudAiplatformV1DisableDetectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], GoogleCloudAiplatformV1Detector::class);
  }
  /**
   * Enables a specific detector, so that it starts scanning. Enabling an already-
   * ACTIVE detector succeeds and changes nothing. (detectors.enable)
   *
   * @param string $name Required. The name of the detector to enable. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param GoogleCloudAiplatformV1EnableDetectorRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GoogleCloudAiplatformV1Detector
   * @throws \Google\Service\Exception
   */
  public function enable($name, GoogleCloudAiplatformV1EnableDetectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enable', [$params], GoogleCloudAiplatformV1Detector::class);
  }
  /**
   * Gets the details of a specific detector, including its current configuration.
   * (detectors.get)
   *
   * @param string $name Required. The resource name of the detector. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param array $optParams Optional parameters.
   *
   * @opt_param string revisionId Optional. Return the detector as configured at
   * this revision. Unset returns the latest revision.
   * @return GoogleCloudAiplatformV1Detector
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1Detector::class);
  }
  /**
   * Lists the detectors in a Location. (detectors.listProjectsLocationsDetectors)
   *
   * @param string $parent Required. The resource name of the Location to list the
   * detectors from. Format: `projects/{project}/locations/{location}`
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. The maximum number of detectors to return.
   * The maximum value is 100; values above 100 will be coerced to 100. If
   * unspecified, at most 10 detectors will be returned.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * `ListDetectors` call. Provide this to retrieve the subsequent page. When
   * paginating, all other parameters provided to `ListDetectors` must match the
   * call that provided the page token.
   * @return GoogleCloudAiplatformV1ListDetectorsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsDetectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListDetectorsResponse::class);
  }
  /**
   * Lists the revisions of a detector, newest first. Each entry is the detector
   * as configured at one revision, with `revision_id` and `revision_create_time`
   * set. `state` and `selected_revision_id` are unset: neither is a property of a
   * revision, and GetDetector returns both. (detectors.listRevisions)
   *
   * @param string $name Required. The detector whose revisions to list. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. The maximum number of revisions to return.
   * The maximum value is 100; values above 100 will be coerced to 100. If
   * unspecified, at most 10 revisions will be returned.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * `ListDetectorRevisions` call. Provide this to retrieve the subsequent page.
   * When paginating, `name` must match the call that provided the page token.
   * @return GoogleCloudAiplatformV1ListDetectorRevisionsResponse
   * @throws \Google\Service\Exception
   */
  public function listRevisions($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('listRevisions', [$params], GoogleCloudAiplatformV1ListDetectorRevisionsResponse::class);
  }
  /**
   * Updates an existing detector. A mask covering `custom_detector_config`
   * replaces the whole config; `state` cannot be changed here, use EnableDetector
   * or DisableDetector. (detectors.patch)
   *
   * @param string $name Identifier. The resource name of the detector. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   * @param GoogleCloudAiplatformV1Detector $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Optional. The list of fields to update.
   * Supported paths are `display_name`, `description` and
   * `custom_detector_config`. `name` and `state` are ignored if named; any other
   * path is rejected with INVALID_ARGUMENT.
   * @return GoogleCloudAiplatformV1Detector
   * @throws \Google\Service\Exception
   */
  public function patch($name, GoogleCloudAiplatformV1Detector $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1Detector::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsDetectors::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDetectors');
