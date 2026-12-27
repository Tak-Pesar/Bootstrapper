[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DcOption

# DcOption

Information for connection to data center

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DcOption/](https://tl.liveproto.dev/type/DcOption/)
* Telegram docs : [core.telegram.org/type/DcOption](https://core.telegram.org/type/DcOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`dcOption`](../../constructor/dcOption/README.md) | `#18b7a10d` | Data center |

## Signature

```tl
dcOption#18b7a10d flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true static:flags.4?true this_port_only:flags.5?true id:int ip_address:string port:int secret:flags.10?bytes = DcOption;
```

## Used by

### Contained in 2

[`config`](../../constructor/config/README.md) , [`updateDcOptions`](../../constructor/updateDcOptions/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
