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

use Google\Service\Aiplatform\GenaiVertexV1CreateDecisionRequest;
use Google\Service\Aiplatform\GenaiVertexV1CreateDecisionResponse;

/**
 * The "decisions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $aiplatformService = new Google\Service\Aiplatform(...);
 *   $decisions = $aiplatformService->projects_locations_decisions;
 *  </code>
 */
class ProjectsLocationsDecisions extends \Google\Service\Resource
{
  /**
   * Evaluates a batch of structured decision questions against a shared context
   * state. (decisions.create)
   *
   * @param string $parent Required. The location to evaluate the decisions in.
   * Format: `projects/{project}/locations/{location}` Supported only by the
   * Vertex API.
   * @param GenaiVertexV1CreateDecisionRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GenaiVertexV1CreateDecisionResponse
   * @throws \Google\Service\Exception
   */
  public function create($parent, GenaiVertexV1CreateDecisionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GenaiVertexV1CreateDecisionResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsDecisions::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDecisions');
