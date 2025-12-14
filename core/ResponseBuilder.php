<?php

namespace Core;

use App\Exceptions\ControllerException;
use Core\Intent\ErrorIntent;
use Core\Intent\RedirectIntent;
use Core\Intent\ResponseIntent;

class ResponseBuilder {
    private BaseIntent $output;

    public function __construct($output) {
        $this->output = $output;
    }

    public function get_response(): Response {
        if ( $this->output instanceof ResponseIntent ) {
            return new Response($this->output->content, $this->output->status);
        }

        if ( $this->output instanceof RedirectIntent ) {
            return new Response('Redirect', $this->output->status, ["Location" => $this->output->url]);
        }

        if ( $this->output instanceof ErrorIntent ) {
            return new Response($this->output->content, $this->output->status);
        }

        throw new BaseException('Invalid Output');
    }
}