# To learn more about how to use Nix to configure your environment
# see: https://developers.google.com/idx/guides/customize-idx-env
{ pkgs, ... }: {
  # Which nixpkgs channel to use.
  channel = "stable-24.11"; # or "unstable"

  # Use https://search.nixos.org/packages to find packages
  packages = [
    pkgs.php84
    pkgs.php84Packages.composer
    pkgs.nodejs_22
    pkgs.sqlite
  ];

  # Sets environment variables in the workspace
  env = {
    # You can set custom env vars here
  };

  idx = {
    # Search for the extensions you want on https://open-vsx.org/ and use "publisher.id"
    extensions = [
      "onecentlin.laravel-blade"
      "onecentlin.laravel5-snippets"
      "bmewburn.vscode-intelephense-client"
    ];

    # Workspace lifecycle hooks
    workspace = {
      # Runs when a workspace is first created
      onCreate = {
        setup = ''
          composer install
          npm install
          cp .env.example .env
          php artisan key:generate
          touch database/database.sqlite
          php artisan migrate --force
          php artisan db:seed --force
        '';
      };
      # Runs when the workspace is (re)started
      onStart = {
        # Start Vite dev server in the background
        run-vite = "npm run dev";
      };
    };

    # Enable previews
    previews = {
      enable = true;
      previews = {
        web = {
          # Run the PHP built-in server
          command = ["php" "artisan" "serve" "--port" "8080" "--host" "0.0.0.0"];
          manager = "web";
          env = {
            PORT = "8080";
          };
        };
      };
    };
  };
}
