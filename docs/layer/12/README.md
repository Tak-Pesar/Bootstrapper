[Overview](../../README.md) / [Layers](../../layers.md) / Layer 12

# Layer 12

Compared with layer 11

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/12.json)
* Files : `12.json`
* Previous : [Layer 11](../../layer/11/README.md)
* Next : [Layer 13](../../layer/13/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/12/](https://tl.liveproto.dev/layer/12/)

## Methods `+2 -1`

### Added 2

```diff
+ help.getSupport#9cdf08cd = help.Support;
+ invokeWithLayer12#dda60d3c {X:Type} query:!X = X;
```

[`help.getSupport`](../../method/help.getSupport/README.md)

### Removed 1

```diff
- invokeWithLayer11#a6b88fdf {X:Type} query:!X = X;
```

## Constructors `+1 ~2`

### Added 1

```diff
+ help.support#17c6b5f6 phone_number:string user:User = help.Support;
```

[`help.support`](../../constructor/help.support/README.md)

### Changed 2

```diff
- auth.sentCode#2215bcbd phone_registered:Bool phone_code_hash:string = auth.SentCode;
+ auth.sentCode#efed51d9 phone_registered:Bool phone_code_hash:string send_call_timeout:int is_password:Bool = auth.SentCode;
- config#232d5905 date:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int = Config;
+ config#2e54dd74 date:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int = Config;
```

[`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`config`](../../constructor/config/README.md)

## Types `+1`

### Added 1

[`help.Support`](../../type/help.Support/README.md)
