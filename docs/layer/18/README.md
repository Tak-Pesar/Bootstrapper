[Overview](../../README.md) / [Layers](../../layers.md) / Layer 18

# Layer 18

Compared with layer 17

* Date : 2014-10-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/30ae07308075d119b21060697231f99cbef8f89c/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 17](../../layer/17/README.md)
* Next : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/18/](https://tl.liveproto.dev/layer/18/)

Layer 17 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+4 -1`

### Added 4

```diff
+ account.checkUsername#2714d86c username:string = Bool;
+ account.updateUsername#3e0bdd7c username:string = User;
+ contacts.search#11f812d8 q:string limit:int = contacts.Found;
+ invokeWithLayer18#1c900537 {X:Type} query:!X = X;
```

[`account.checkUsername`](../../method/account.checkUsername/README.md) , [`account.updateUsername`](../../method/account.updateUsername/README.md) , [`contacts.search`](../../method/contacts.search/README.md)

### Removed 1

```diff
- invokeWithLayer17#50858a19 {X:Type} query:!X = X;
```

## Constructors `+3 ~6`

### Added 3

```diff
+ contactFound#ea879f95 user_id:int = ContactFound;
+ contacts.found#566000e results:Vector<ContactFound> users:Vector<User> = contacts.Found;
+ updateServiceNotification#382dd3e4 type:string message:string media:MessageMedia popup:Bool = Update;
```

[`contacts.found`](../../constructor/contacts.found/README.md) , [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md)

### Changed 6

```diff
- updateUserName#da22d9ad user_id:int first_name:string last_name:string = Update;
+ updateUserName#a7332b73 user_id:int first_name:string last_name:string username:string = Update;
- userContact#f2fb8319 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userContact#cab35e18 id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userDeleted#b29ad7cc id:int first_name:string last_name:string = User;
+ userDeleted#d6016d7a id:int first_name:string last_name:string username:string = User;
- userForeign#5214c89d id:int first_name:string last_name:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
+ userForeign#75cf7a8 id:int first_name:string last_name:string username:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
- userRequest#22e8ceb0 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userRequest#d9ccc4ef id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userSelf#720535ec id:int first_name:string last_name:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
+ userSelf#7007b451 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
```

[`updateUserName`](../../constructor/updateUserName/README.md)

## Types `+2`

### Added 2

`ContactFound`

[`contacts.Found`](../../type/contacts.Found/README.md)
