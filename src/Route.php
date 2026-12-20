<?php

namespace Nigr\Router;

class Route
{
	private Helpers $helpers;
	private string $method;
	private string $fullPath;
	private array $path;
	private array $handler;
	private string | null $paramName;

	public function __construct(string $method, string $path, array $handler)
	{
		$this->helpers = new Helpers();
		$this->method = strtolower($method);
		$this->handler = $handler;
		$this->fullPath = $path;

		list($path, $this->paramName) = $this->helpers->getPathAndParamKeyFromPath($path);

		$this->path = explode('/', trim($path, '/'));
	}

	/**
	 * @return string
	 */
	public function getMethod(): string
	{
		return $this->method;
	}

	/**
	 * @return string
	 */
	public function getFullPath(): string
	{
		return $this->fullPath;
	}

	/**
	 * @return array
	 */
	public function getPath(): array
	{
		return $this->path;
	}

	/**
	 * @return array
	 */
	public function getHandler(): array
	{
		return $this->handler;
	}

	/**
	 * @return string|null
	 */
	public function getParamName(): string|null
	{
		return $this->paramName;
	}
}
