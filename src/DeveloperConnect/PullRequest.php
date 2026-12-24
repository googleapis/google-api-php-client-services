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

namespace Google\Service\DeveloperConnect;

class PullRequest extends \Google\Model
{
  /**
   * Mergeability state is unspecified.
   */
  public const MERGEABILITY_MERGEABILITY_UNSPECIFIED = 'MERGEABILITY_UNSPECIFIED';
  /**
   * The pull request can be merged cleanly without Git conflicts.
   */
  public const MERGEABILITY_MERGEABLE = 'MERGEABLE';
  /**
   * The pull request has merge conflicts and cannot be merged cleanly.
   */
  public const MERGEABILITY_CONFLICTING = 'CONFLICTING';
  /**
   * The mergeability state is currently being computed asynchronously by the
   * upstream SCM provider.
   */
  public const MERGEABILITY_COMPUTING = 'COMPUTING';
  /**
   * Default value. Uses the upstream repository's default setting.
   */
  public const SOURCE_BRANCH_DELETION_POLICY_SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED = 'SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED';
  /**
   * Delete the source branch when the pull request is merged.
   */
  public const SOURCE_BRANCH_DELETION_POLICY_DELETE_ON_MERGE = 'DELETE_ON_MERGE';
  /**
   * Keep the source branch when the pull request is merged.
   */
  public const SOURCE_BRANCH_DELETION_POLICY_KEEP_ON_MERGE = 'KEEP_ON_MERGE';
  /**
   * Default value.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The PR is open.
   */
  public const STATE_OPEN = 'OPEN';
  /**
   * The PR is closed.
   */
  public const STATE_CLOSED = 'CLOSED';
  /**
   * The PR is merged.
   */
  public const STATE_MERGED = 'MERGED';
  /**
   * The PR is declined. Only used by SCM providers that support declining pull
   * requests. Never used for GitHub, GitHub Enterprise, GitLab, or GitLab
   * Enterprise, where a pull request closed without being merged is `CLOSED`.
   */
  public const STATE_DECLINED = 'DECLINED';
  /**
   * Output only. The username of the author.
   *
   * @var string
   */
  public $author;
  /**
   * Required. The name of the target (base) branch that the changes are merged
   * into.
   *
   * @var string
   */
  public $baseRef;
  /**
   * Output only. The base commit SHA. For GitHub and GitHub Enterprise, this is
   * the tip of the base branch recorded on the pull request. For GitLab and
   * GitLab Enterprise, this is the merge-base commit and may be empty in list
   * responses or while diff references are still being computed.
   *
   * @var string
   */
  public $baseSha;
  /**
   * Optional. The body description of the PR.
   *
   * @var string
   */
  public $body;
  /**
   * Output only. When the PR was closed.
   *
   * @var string
   */
  public $closeTime;
  /**
   * Output only. When the PR was created.
   *
   * @var string
   */
  public $createTime;
  /**
   * Output only. When the PR was declined. Only set for SCM providers that
   * support declining pull requests. Never set for GitHub, GitHub Enterprise,
   * GitLab, or GitLab Enterprise, where a pull request closed without being
   * merged is `CLOSED`.
   *
   * @var string
   */
  public $declineTime;
  /**
   * Output only. Whether the Pull Request is a draft. Ignored by
   * `OpenGitRepositoryLinkPullRequest`.
   *
   * @var bool
   */
  public $draft;
  /**
   * Required. The name of the source (head) branch that contains the changes.
   *
   * @var string
   */
  public $headRef;
  /**
   * Output only. The commit SHA of the head (source) branch tip.
   *
   * @var string
   */
  public $headSha;
  /**
   * Output only. The HTML URL of the pull request on the SCM provider.
   *
   * @var string
   */
  public $htmlUrl;
  /**
   * Optional. The ID of the PR, assigned by the SCM provider (for example,
   * "45"). Ignored by `OpenGitRepositoryLinkPullRequest`.
   *
   * @var string
   */
  public $id;
  /**
   * Output only. When the PR was merged.
   *
   * @var string
   */
  public $mergeTime;
  /**
   * Output only. The mergeability state of the pull request.
   *
   * @var string
   */
  public $mergeability;
  /**
   * Optional. Policy for deleting the source branch when the Pull Request is
   * merged. Currently supported only for GitLab and GitLab Enterprise; ignored
   * when opening a Pull Request on other providers, and left
   * `SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED` in responses when not populated
   * by the provider. If `SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED` when
   * opening a Pull Request, the upstream repository's default setting is used.
   *
   * @var string
   */
  public $sourceBranchDeletionPolicy;
  /**
   * Output only. The current state of the PR.
   *
   * @var string
   */
  public $state;
  /**
   * Required. The title of the PR.
   *
   * @var string
   */
  public $title;
  /**
   * Output only. When the PR was updated.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Output only. The username of the author.
   *
   * @param string $author
   */
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  /**
   * @return string
   */
  public function getAuthor()
  {
    return $this->author;
  }
  /**
   * Required. The name of the target (base) branch that the changes are merged
   * into.
   *
   * @param string $baseRef
   */
  public function setBaseRef($baseRef)
  {
    $this->baseRef = $baseRef;
  }
  /**
   * @return string
   */
  public function getBaseRef()
  {
    return $this->baseRef;
  }
  /**
   * Output only. The base commit SHA. For GitHub and GitHub Enterprise, this is
   * the tip of the base branch recorded on the pull request. For GitLab and
   * GitLab Enterprise, this is the merge-base commit and may be empty in list
   * responses or while diff references are still being computed.
   *
   * @param string $baseSha
   */
  public function setBaseSha($baseSha)
  {
    $this->baseSha = $baseSha;
  }
  /**
   * @return string
   */
  public function getBaseSha()
  {
    return $this->baseSha;
  }
  /**
   * Optional. The body description of the PR.
   *
   * @param string $body
   */
  public function setBody($body)
  {
    $this->body = $body;
  }
  /**
   * @return string
   */
  public function getBody()
  {
    return $this->body;
  }
  /**
   * Output only. When the PR was closed.
   *
   * @param string $closeTime
   */
  public function setCloseTime($closeTime)
  {
    $this->closeTime = $closeTime;
  }
  /**
   * @return string
   */
  public function getCloseTime()
  {
    return $this->closeTime;
  }
  /**
   * Output only. When the PR was created.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Output only. When the PR was declined. Only set for SCM providers that
   * support declining pull requests. Never set for GitHub, GitHub Enterprise,
   * GitLab, or GitLab Enterprise, where a pull request closed without being
   * merged is `CLOSED`.
   *
   * @param string $declineTime
   */
  public function setDeclineTime($declineTime)
  {
    $this->declineTime = $declineTime;
  }
  /**
   * @return string
   */
  public function getDeclineTime()
  {
    return $this->declineTime;
  }
  /**
   * Output only. Whether the Pull Request is a draft. Ignored by
   * `OpenGitRepositoryLinkPullRequest`.
   *
   * @param bool $draft
   */
  public function setDraft($draft)
  {
    $this->draft = $draft;
  }
  /**
   * @return bool
   */
  public function getDraft()
  {
    return $this->draft;
  }
  /**
   * Required. The name of the source (head) branch that contains the changes.
   *
   * @param string $headRef
   */
  public function setHeadRef($headRef)
  {
    $this->headRef = $headRef;
  }
  /**
   * @return string
   */
  public function getHeadRef()
  {
    return $this->headRef;
  }
  /**
   * Output only. The commit SHA of the head (source) branch tip.
   *
   * @param string $headSha
   */
  public function setHeadSha($headSha)
  {
    $this->headSha = $headSha;
  }
  /**
   * @return string
   */
  public function getHeadSha()
  {
    return $this->headSha;
  }
  /**
   * Output only. The HTML URL of the pull request on the SCM provider.
   *
   * @param string $htmlUrl
   */
  public function setHtmlUrl($htmlUrl)
  {
    $this->htmlUrl = $htmlUrl;
  }
  /**
   * @return string
   */
  public function getHtmlUrl()
  {
    return $this->htmlUrl;
  }
  /**
   * Optional. The ID of the PR, assigned by the SCM provider (for example,
   * "45"). Ignored by `OpenGitRepositoryLinkPullRequest`.
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * Output only. When the PR was merged.
   *
   * @param string $mergeTime
   */
  public function setMergeTime($mergeTime)
  {
    $this->mergeTime = $mergeTime;
  }
  /**
   * @return string
   */
  public function getMergeTime()
  {
    return $this->mergeTime;
  }
  /**
   * Output only. The mergeability state of the pull request.
   *
   * Accepted values: MERGEABILITY_UNSPECIFIED, MERGEABLE, CONFLICTING,
   * COMPUTING
   *
   * @param self::MERGEABILITY_* $mergeability
   */
  public function setMergeability($mergeability)
  {
    $this->mergeability = $mergeability;
  }
  /**
   * @return self::MERGEABILITY_*
   */
  public function getMergeability()
  {
    return $this->mergeability;
  }
  /**
   * Optional. Policy for deleting the source branch when the Pull Request is
   * merged. Currently supported only for GitLab and GitLab Enterprise; ignored
   * when opening a Pull Request on other providers, and left
   * `SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED` in responses when not populated
   * by the provider. If `SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED` when
   * opening a Pull Request, the upstream repository's default setting is used.
   *
   * Accepted values: SOURCE_BRANCH_DELETION_POLICY_UNSPECIFIED,
   * DELETE_ON_MERGE, KEEP_ON_MERGE
   *
   * @param self::SOURCE_BRANCH_DELETION_POLICY_* $sourceBranchDeletionPolicy
   */
  public function setSourceBranchDeletionPolicy($sourceBranchDeletionPolicy)
  {
    $this->sourceBranchDeletionPolicy = $sourceBranchDeletionPolicy;
  }
  /**
   * @return self::SOURCE_BRANCH_DELETION_POLICY_*
   */
  public function getSourceBranchDeletionPolicy()
  {
    return $this->sourceBranchDeletionPolicy;
  }
  /**
   * Output only. The current state of the PR.
   *
   * Accepted values: STATE_UNSPECIFIED, OPEN, CLOSED, MERGED, DECLINED
   *
   * @param self::STATE_* $state
   */
  public function setState($state)
  {
    $this->state = $state;
  }
  /**
   * @return self::STATE_*
   */
  public function getState()
  {
    return $this->state;
  }
  /**
   * Required. The title of the PR.
   *
   * @param string $title
   */
  public function setTitle($title)
  {
    $this->title = $title;
  }
  /**
   * @return string
   */
  public function getTitle()
  {
    return $this->title;
  }
  /**
   * Output only. When the PR was updated.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PullRequest::class, 'Google_Service_DeveloperConnect_PullRequest');
