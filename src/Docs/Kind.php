<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Docs;

enum Kind : string {
	case METHOD = 'method';
	case CONSTRUCTOR = 'constructor';
	case TYPE = 'type';

	public function plural() : string {
		return $this->value.chr(115);
	}
}

?>