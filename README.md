<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">

</p>

# Table of Contents


## About This Project 
Smart Content & Media Management System (CMS + Media + Analytics) A real-world Admin Panel–driven application where admins manage users, content, media, categories, roles, approvals, analytics, and settings.

- 👉 Think: Blog + Media Library + Role-based Admin Panel 
- 👉 Almost every company uses something like this internally. 
- 🧩 What You Will Build (High Level) An Admin Dashboard where: 

Features:
- Admins manage users & roles
- Editors manage posts & images 
- Media gallery with modal preview 
- Category/tag based filtering 
- Approval workflow 
- Analytics dashboard 
- App settings 
- Notifications 
All built purely with Filament v4


## Installation

- Step:1 ```laravel new laravel-filament-self-project-1```
- Step:2 ```cd laravel-filament-self-project-1```
- Step:3 `composer require filament/filament:"^4.0"`
- Step:4 `php artisan filament:install --panels`

## Database setup

- Step:5 `php artisan migrate`
- Step:6 `php artisan make:filament-user`

enter credentials like name ,email , password and create user.
### Ex- name: `admin` , email: `admin@gmail.com` , password: `12345678`

### Start Project

- Step:7 `php artisan serve`

Open link `http://localhost:8000/admin`


## Visit Admin Panel
open app/Filament/AdminPanelProvider.php -> add `profile()` you see the your profile page.


## Creating The Resources

- ### User Resource

`php artisan make:filament-resource User` this command create user resource.where we get all of these for crud operations.

Location - 📂app/Filament/Resources/Users

to change navigation icon open 📄app/Filament/Resources/Users/UserResource.php -> add this line 

`protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';`

#### ------------------------------Role Based Authentication ---------------------------------------

- Step: 1 create a role column in users table by this command
`php artisan make:migration add_role_to_users_table` ->
open migration file add -> `$table->string('role')->default('viewer');`

- Step: 2 run migration
`php artisan migrate`

- Step: 3 open 📄app/Models/User.php -> add this line to **define Roles**

```  
    const ROLE_ADMIN  = 'admin';
    const ROLE_EDITOR = 'editor';
    const ROLE_AUTHOR = 'author';
    const ROLE_VIEWER = 'viewer';

    public function isAdmin(): bool
        {
            return $this->role === self::ROLE_ADMIN;
        }
```
**also add `role` in `$fillable` array**

- Step: 4 open 📄app/Filament/Resources/Users/Schemes/UserForm.php -> add this line to set the role value

```
Select::make('role')
                     ->native(false)
                    ->default('viewer')
                    ->required()
                    ->options([
                        'admin' => 'Admin',
                        'editor' => 'Editor',
                        'author' => 'Author',
                        'viewer' => 'Viewer',
                    ])
                    ->required(),
```

- Step: 5 Hide Users menu for non-Admin

open 📄app/Filament/Resources/Users/UserResource.php -> add this line beacuse we dont want❌ to show *users menu* for *non-admin users*
```
public static function canViewAny(): bool
{
    return auth()->user()?->role === 'admin';
}
```

- Step: 6 Show role column in users table
open 📄app/Filament/Resources/Users/Tables/UsersTable.php -> add this line , here we want to show role as per conditions with icon and color.
```
TextColumn::make('role')
                    ->label('Role')
                    ->icon(fn ($state) => match ($state) {
                        'admin'  => 'heroicon-o-shield-check',
                        'editor' => 'heroicon-o-pencil-square',
                        'viewer' => 'heroicon-o-eye',
                        'author' => 'heroicon-o-book-open',
                        default  => null,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'author' => 'info',
                        'editor' => 'warning',
                        'admin' => 'success',
                        'viewer' => 'danger',
                    })
                    ->searchable(),
```
- Bonus : 

if yoou want to add icon before `New Users | Edit | Delete` then -> open 📄app/Filament/Resources/Users/Pages -> add `->icon('__icon__name__')` method after action. 
Exapmple: `EditAction::make()->icon('heroicon-o-pencil-square')`

if you want to view the records then -> open 📄app\Filament\Resources\Users\Schemas\UserInfolist.php -> add these line here we create a section with title and make columns 3.
```
Section::make("User Information")
               ->columns(3)
               ->schema([
                    TextEntry::make('name'),
                    TextEntry::make('email')
                        ->label('Email address'),
                    TextEntry::make('role')
                        ->label('Role')->badge()->color(fn (string $state): string => match ($state) {
                            'author' => 'info',
                            'editor' => 'warning',
                            'admin' => 'success',
                            'viewer' => 'danger',
                        }),
                    TextEntry::make('created_at')
                        ->dateTime()
                        ->placeholder('-')->since(),
                    TextEntry::make('updated_at')
                        ->dateTime()
                        ->placeholder('-')->since(),
               ])
```
#### -----------------End----of-----Role Based Authentication---------------------------------------

- ### Category Resource

- Step:1 `php artisan make:model Category -m`

here we have three feild name,slug and is_active(true default)
- Step:2 `php artisan migrate`
- Step:3 `php artisan make:filament-resource Category`

Now first go to model and add **fillable feilds**

then go to -> 📄app/Filament/Resources/Categories/Schemas/CategoryForm.php ->add these lines

```
Section::make("Create Category")->components([
                    TextInput::make('name')
                    ->live(onBlur:true)
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', str($state)->slug());
                    })
                    ->required(),
                TextInput::make('slug')->readOnly()
                    ->required(),
```

- ⭐⭐ here a post belongs to multiple categories and a category can have multiple posts so we use many to many relationship. thats why we craete a **PIVOT TABLE** to handle these.

- Step:4 `php artisan make:migration create_category_post_table`

open migration file and add these lines

```
$table->foreignId('category_id')->constrained()->cascadeOnDelete();
$table->foreignId('post_id')->constrained()->cascadeOnDelete();
```

- Step:4 `php artisan migrate`

- ### Post Resource

- Step:1 `php artisan make:model Post -m`

here we have three feild user_id,title,slug,body,featured_image,status (draft,pending,published)
- Step:2 `php artisan migrate`
- Step:3 `php artisan make:filament-resource Post`

Now first go to model and add all the feilds into **fillable array**
-> then add these line for [ 1️⃣(user belongs to post / a post is created by user) 2️⃣(a post can have multiple categories and a category can have multiple posts) ]
```
 public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }
public function categories():BelongsToMany{
        return $this->belongsToMany(Category::class);
    }
```

Now our primary goal 

📌 User can not set who write the post. its automatically set which user created the post.
for that open 📄app\Filament\Resources\Posts\Pages\CreatePost.php -> add this line means when user create a post then it will automatically set user_id for that we use `mutateFormDataBeforeCreate(array $data)`
```
 protected function mutateFormDataBeforeCreate(array $data): array{
        $data['user_id'] = auth()->id();
        return $data;
    }
```

📌 Status Permission of post

- Author
    - can only change the status from 
       - draft
       - pending

- Editor | Admin
    - can only change the status from 
       - draft
       - pending
       - published ✅

we can handle these in two ways
- From Frontend
      - open PostForm.php -> add these lines

        ```
        Select::make('status')
                    ->options(function () {
                        $role=auth()->user()->role;
                        if($role=='author'){
                            return [
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                            ];
                        }else if(in_array($role,['editor','admin'])){
                            return [
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                                'published' => 'Published',
                            ];
                        }else{
                            return [
                                'draft' => 'Draft',
                            ];
                        }
                    })
                    ->default('draft')->native(false)
                    ->required(), 
        ```
    
    - From Backend
       - we create a policy named PostPolicy for protecting the hacking.
          - 1️⃣ create policy using 
             ``` php artisan make:policy PostPolicy --model=Post ```
          - 2️⃣ open PostPolicy.php and add make `true` of every nethod of PostPolicy
          - 3️⃣ open PostResource.php and add this line 
             ```
                 public function create(User $user): bool
                        {
                            return in_array($user->role, ['editor', 'admin','author']);
                        }


                public function update(User $user, Post $post): bool
                {
                    if ($user->role == 'author' && in_array($post->status, ['draft', 'pending'])) {
                        return true;
                    }
                    if (in_array($user->role, ['editor', 'admin']) && in_array($post->status, ['draft', 'pending', 'published'])) {
                        return true;
                    }
                    return false;
                    
                }

                
                public function delete(User $user, Post $post): bool
                {
                    return true;
                }
             ```

📌 Author can see their own posts. `but` Editor and Admin can see all posts. and Admin and Editor can see all the post those status is not draft.

to do this we have to change or overwrite the query using `getEloquentQuery()` method.

open PostResource.php and add this line
```
 public static function getEloquentQuery(): Builder
    {
        $data=parent::getEloquentQuery();

        if(in_array(auth()->user()->role,['admin','editor'])){
            return $data->where('status','!=','draft');
        }

        if(auth()->user()->role=='author'){
             return $data->where('user_id', auth()->id());
        }
        return $data;
    }
```

📌 Only Editor and Admin can See Who Create the Post.

go to 📄app\Filament\Resources\Posts\Tables\PostsTable.php -> and paste the code

```
TextColumn::make('user.name')
                ->label('Author')
                ->hidden(function(){
                    if(auth()->user()->role=='author'){
                        return true;
                    }
                    return false;
                })
                ->searchable(),
```

📌 Only Admin can See Some Feilds of table and rest are toggleable.

go to 📄app\Filament\Resources\Posts\Tables\PostsTable.php -> and paste the code

```
        ->toggleable(
                        isToggledHiddenByDefault: auth()->user()->role === 'admin'?true:false
                    )
```

📌 When Editor Approved the post then update approved_at and approved_by columns.

go to 📄app\Filament\Resources\Posts\Pages\EditPost.php -> and paste the code

```
protected function mutateFormDataBeforeSave(array $data): array
    {
        if($data['status']=='approved'){
            $data['approved_by'] = auth()->user()->name;
            $data['approved_at'] = now();
        }else if(in_array($data['status'],['pending','draft','rejected'])){
            $data['approved_by'] =null;
            $data['approved_at'] = null;
        }
        return $data;
       // dd($data);
    }
```


### Notification System


| Event                   | Who gets notification |
| ------------------------| --------------------- |
| Author submits post     | Editor / Admin  |
| Post approved           | Author  |
| Post rejected           | Author  |

📌 Notification System

here we use Database Notification of Filament. 

- `Normal ✅` (built in ajax during 1 min time interval we adjust intreval according to our requirement)
- `No Queue & No Job ❌` (we don't use queue to send notification)

#### Step:1 Create a `Laravel Notification Class`

```
php artisan make:notification PostStatusChanged
```
it will create a notification class in 📄app\Notifications\PostStatusChanged.php

#### Step:2 Create a `table for notification`

just run the below `two command without modifying or touch` any file. just run.
it will create a notification table in database.

```
php artisan notifications:table
php artisan migrate
```

#### Step:3 See Model had `Notifiable` trait or not ?

just include the below.

```
use Notifiable;
```

#### Step:4 add `databaseNotifications()` to AdminPanelProvider.php

just include the below, under `->default()` of panel() method.

```
->databaseNotifications()
```

#### Step:5 setup `PostStatusChanged.php` notification

- 1. add this
    ```
        public function via(object $notifiable): array
            {
                return ['database']; // 👈
            }
    ```

- 2. add this
    ```
        use Filament\Actions\Action;
        use Illuminate\Notifications\Notification;
        use Filament\Notifications\Notification as FilamentNotification;

        public function toDatabase(object $notifiable)
           {
                return FilamentNotification::make()
                    ->title($this->getTitle())
                    ->body($this->getMessage())
                    ->icon($this->getIcon())
                    ->color($this->getColor())
                    ->persistent()
                    ->actions($this->action())
                    ->toDatabase();
            }
    ```
 don't put `:array` in `public function toDatabase(object $notifiable):array` ❌❌

 here in the constructor i recived some data like below

 ```
 public function __construct( 
                                    public ?string $postId=null,
                                    public string $postTitle,
                                    .................
        )
    {
        
    }
 ```

 and i have 5 function to get title, message, icon, color and action like below getTitle(), getMessage(), getIcon(), getColor() and action() all the method are protected


#### Step:6 send `Notification`

just include the below

```
      $post->user->notify(
                new PostStatusChanged(
                      $post->id,
                      $post->title,
                      ......
                    )
                )
```

**⭐⭐here we use USER MODEL to send notification like `$post->user` or `auth()->user()`**

### 📌🔥🔥 **IMPORTANT NOTE**

all the work done in the `EditPost.php` file , here we got two methods
- 1.  protected function mutateFormDataBeforeSave(array $data): array
- 2.  protected function afterSave(): void

in the `mutateFormDataBeforeSave():array` method we got the data before saving and we can modify the data before saving and we can add some logic before saving. 

Example:such as if status is approved then update approved_by and approved_at columns

in the `afterSave():void` method we got the data after saving and we can modify the data after saving and we can add some logic after saving. 
 
Example:such as if status is approved then send notification to author.

in the `mutateFormDataBeforeCreate():array` method we got the data before creating and we can modify the data before creating and we can add some logic before creating. 

Example:such as save the user_id who create the post.


### ⭐Show NO OF POST in a Category in Category Table

#### Step-1
open category model and declare a relation with posts
```
public function posts():BelongsToMany
    {
        return $this->belongsToMany(Post::class,'category_post');
    }
```
belongsToMany → দু’দিকেই অনেক + pivot table

#### Step-2
open 📄app\Filament\Resources\Categories\Tables\CategoriesTable.php -> paste the below code

```
TextColumn::make('posts_count')
                    ->label('Posts')
                    ->placeholder('-')
                    ->counts('posts'),
```


### ⭐Show the post based on status

- 1. #### By Data

Author can only see all the posts with status
- 📄draft
- 🕗pending
- 🚫rejected
- ✅approved
- 💻published
Editor can see all all the posts with status
- 🕗pending
- 🚫rejected
- ✅approved
- 💻published
Admin can see all the posts with status
- ✅approved
- 💻published

#### Step
open 📄app\Filament\Resources\Posts\PostResource.php -> paste the below code

```
public static function getEloquentQuery(): Builder
    {
        //return parent::getEloquentQuery()->where('user_id', auth()->id());
        $data=parent::getEloquentQuery();
        // if(in_array(auth()->user()->role,['admin','editor'])){
        //     return $data->where('status','!=','draft');
        // }
        if(auth()->user()->role=='editor'){
            return $data->where('status','!=','draft');
        }
        if(auth()->user()->role=='admin'){
            return $data->where('status','!=','draft')->where('status','!=','pending')->where('status','!=','rejected');
        }
        if(auth()->user()->role=='author'){
             return $data->where('user_id', auth()->id());
        }
        return $data;
    }
```

`getEloquentQuery()` is a method that is called by Filament to get the query for the resource. so, after getting the query we can modify the query based on our requirements.


- 2. #### By Tabs

open 📄app\Filament\Resources\Posts\Pages\ListPosts.php -> paste the below code

include the below
```
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;


 public function getTabs(): array
    {
        return [
            'All' => Tab::make(),
            'Draft' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft'))
                ->visible(auth()->user()->role == 'author'),
            'Pending' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->hidden(auth()->user()->role == 'admin'),
            'Approved' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'approved')),
            'Rejected' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'rejected'))
                ->hidden(auth()->user()->role == 'admin'),
            'Published' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'published')),
        ];
    }
```

## 📌 WIDGET

### - 1. 📈 Stats

- ### Step-1: Create Stats Widget
```
php artisan make:filament-widget MyWidget
```
Q. Which type of widget would you like to create?

   Stats overview

Q. Would you like to create this widget in a panel? (yes/no) [yes]

   yes

Q. Would you like to create this widget in a resource? (yes/no) [no]

   no

Filament widget created successfully in this Folder [App\Filament\Widgets].

### Step-2: Register Widget to Admin Panel

open 📄app\Providers\Filament\AdminPanelProvider.php -> paste the below code

```
->widgets([
             MyWidget::class,
         ])
```

### Step:3 Set up Widget

open 📄app\Filament\Widgets\MyWidget.php -> paste the below code

- #### ⭐Set Polling interval

`protected ?string $pollingInterval = null;` if you dont need to poll again and again means you dont need live data. `else` you can set the polling interval like `protected ?string $pollingInterval = '30s';` by default it set `5s`.

- #### ⭐⭐ Restriction Access
with the help of below function we set the restriction access. means who can see the widget.
 ```
public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
 ```

### Step:4 Set up Widget Data & ⭐ Role Based

in the  `getStats(): array` function we set the data for the widget. it returns the array and we set the retun data dynamically. for admin return all the data. for editor return all the data except draft. for author return all the data except draft and pending. like that.....

```
protected function getStats(): array
    {
        $user = auth()->user();

        // EDITOR
        if ($user->role === 'editor') {
            return [
                Stat::make('Pending', Post::where('status', 'pending')->count())
                             ->icon('heroicon-o-clock'),
                Stat::make('Approved', Post::where('status', 'approved')->count())
                             ->icon('heroicon-o-check-circle'),
                Stat::make('Rejected', Post::where('status', 'rejected')->count())
                             ->icon('heroicon-o-x-circle'),
            ];
        }

        // ADMIN
        return [
            Stat::make('Approved Posts', Post::where('status', 'approved')->count())
                             ->icon('heroicon-o-check-circle'),
            Stat::make('Published Posts', Post::where('status', 'published')->count())
                            ->icon('heroicon-o-document-text'),
        ];
    }
```

### - 2. 📊 Charts

- ### Step-1: Create Chart Widget
```
php artisan make:filament-widget MyChartWidget
```
Q. Which type of widget would you like to create?

   Chart

Q. Would you like to create this widget in a panel? (yes/no) [yes]

   yes

Q. Would you like to create this widget in a resource? (yes/no) [no]

   no

Q. Which type of chart would you like to create? [Line chart]
  Bar chart 
  Bubble chart
  Doughnut chart
  Line chart
  Pie chart
  Polar area chart
  Radar chart
  Scatter chart

Pie chart or Bar chart  or any thing.

Filament widget created successfully in this Folder [App\Filament\Widgets].

### Step-2: Register Widget to Admin Panel
`same as stats widget`

### Step:3 Set up Widget

open 📄app\Filament\Widgets\MyChartWidget.php -> paste the below code

- #### Set Polling interval
`same as stats widget`

- #### Restriction Access
`same as stats widget`


### Step:4 Set up Widget Data

in the  `getData(): array` function we set the data for the widget. it returns the array and we set the retun data dynamically. for admin return all the data. for editor return all the data except draft. for author return all the data except draft and pending. like that.....

```
protected function getData(): array
    {
        $user = auth()->user();

        if ($user->role == 'editor') {
            return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [
                            Post::whereStatus('pending')->count(),
                            Post::whereStatus('approved')->count(),
                            Post::whereStatus('rejected')->count(),
                            Post::whereStatus('published')->count(),
                        ],
                    ],
                ],
                'labels' => ['Pending', 'Approved', 'Rejected', 'Published'],
            ];
        }

        return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [
                            Post::whereStatus('approved')->count(),
                            Post::whereStatus('published')->count(),
                        ],
                    ],
                ],
                'labels' => ['Approved','Published'],
            ];
    }
```

### Step:5 ⭐⭐Set Background Color of Pie Chart

go to widget file -> inside dataset `array`  add `backgroundColor` key after `data` key.

```
'datasets' => [
                [
                    'data' => [
                        ........
                    ],
                    'backgroundColor' => [
                        'rgb(188, 0, 0)',
                        ......
                    ],
                ],
            ],
```

### Step:6 ⭐Set Color of Line Chart
add the below code in widget file.
`protected string $color = 'success';`

### Step:7 ⭐Set Order for Stats and Charts
add the below code in widget file.

`protected static ?int $sort = 1;`

here you have to manually set the value for every widget.

### Step:8 ⭐Set full width of any Stats and Charts
add the below code in widget file.

`protected int|string|array $columnSpan = 'full';`


## 📌🔥🔥 Customize Admin Panel

### 1️⃣Set Panel Logo Favicon
go to 📄app\Providers\Filament\AdminPanelProvider.php -> and set the `logo`, `favicon` , `brandname` etc.

```
.......
  return $panel
            ->brandName('PostFlow CMS')
            ->brandLogo(asset('logo/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('logo/logo.png'))
```

### 2️⃣Set sidebar Collapsible OnDesktop and set the width of sidebar
go to 📄app\Providers\Filament\AdminPanelProvider.php -> paste the below code 
```
.......
  return $panel
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16rem')
```

### 3️⃣Remove the global search from navbar
go to 📄app\Providers\Filament\AdminPanelProvider.php -> paste the below code 
```
.......
  return $panel
            ->globalSearch(false)
```

### 4️⃣Show or Hide and Resource based on user role
go to and resource and open the __name__Resource.php file -> then paste the below code

```
public static function canViewAny(): bool
    {
       return auth()->user()?->role === 'admin';
     }
```
`canViewAny()` return boolean value by default `true` means everyone show.